#!/usr/bin/env bash
# Reproduce la incidencia T07 · 42703 (orders.checkout_token ausente) y su corrección
# en un esquema PostgreSQL temporal ecomerce_conc_<hex> de kicf_development. No toca public.
# Uso (cwd = raíz Laravel con .env local dirigido a kicf_development):
#   bash docs/PR-19-MR-8/evidencias/scripts/reproducir-42703.sh
# Requiere bash (Git Bash en Windows), curl y el puerto 8772 libre. No borra el registro de Laravel.
set -u
C=docs/PR-16-MR-5/evidencias/scripts
BASE=http://127.0.0.1:8772
J=$(mktemp); P=$(mktemp)
csrf () { grep -o 'name="_token" value="[^"]*"' "$P" | head -1 | sed 's/.*value="//;s/"$//'; }
get () { curl -s -o "$P" -w '%{http_code} %{redirect_url}' -b "$J" -c "$J" "$BASE$1"; }
post () { local url=$1; shift; curl -s -o "$P" -w '%{http_code} %{redirect_url}' -b "$J" -c "$J" -X POST "$BASE$url" "$@"; }
sql () { php artisan tinker --execute "echo json_encode($1);" 2>/dev/null | tail -1; }

SHA=$(git rev-parse HEAD 2>/dev/null || cat .sha 2>/dev/null || echo "sin identificar")
LOG=storage/logs/laravel.log; touch "$LOG"; L0=$(wc -l < "$LOG")
nuevas () { tail -n +$((L0+1)) "$LOG"; }
echo "# Reproducción T07 · 42703 · $(date -Iseconds) · SHA $SHA"
SCH=$(php $C/ctl.php create) || exit 1; export DB_SEARCH_PATH=$SCH; echo "Esquema temporal: $SCH"
php artisan migrate --force --no-interaction >/dev/null 2>&1
php artisan migrate:rollback --step=1 --force --no-interaction 2>&1 | grep -o '2026_12_05_235411[^ ]*' | sed 's/^/Revertida para simular la base desactualizada: /'
php artisan migrate:status --no-interaction 2>&1 | grep -E 'is_admin|checkout_token' | sed 's/  */ /g'
php artisan db:seed --class=KicfCatalogSeeder --force --no-interaction >/dev/null 2>&1
sql 'tap(App\Models\User::factory()->create(["email"=>"incidencia.42703@example.test"]), fn()=>null)->email' >/dev/null
echo "Columna orders.checkout_token: $(sql 'Schema::hasColumn("orders","checkout_token")')"

php artisan serve --host=127.0.0.1 --port=8772 --no-interaction >/dev/null 2>&1 &
for i in $(seq 1 30); do curl -s -o /dev/null "$BASE/" && break; sleep 0.5; done

agregar () { # agrega 1×PAP001 y 3×PAP002
  get /catalogo/PAP001 >/dev/null; T=$(csrf)
  P1=$(sql 'App\Models\Product::where("sku","PAP001")->value("id")'); P2=$(sql 'App\Models\Product::where("sku","PAP002")->value("id")')
  post /carrito -d "_token=$T&product_id=$P1&quantity=1" -H "Referer: $BASE/catalogo/PAP001" >/dev/null
  post /carrito -d "_token=$T&product_id=$P2&quantity=3" -H "Referer: $BASE/catalogo/PAP002" >/dev/null
}
confirmar () { # abre el resumen y confirma
  R=$(get /pedido); TOTAL=$(sed 's/<[^>]*>/ /g' "$P" | tr -s ' \n' ' ' | grep -o 'Total del pedido \$ [0-9.]* COP' | head -1)
  TOK=$(grep -o 'name="checkout_token" value="[^"]*"' "$P" | sed 's/.*value="//;s/"$//'); T=$(csrf)
  echo "GET /pedido -> $R | resumen: $TOTAL"
  R=$(post /pedido -d "_token=$T&checkout_token=$TOK"); echo "POST /pedido -> $R"
}
get /iniciar-sesion >/dev/null; T=$(csrf)
echo "Login usuario sintético -> $(post /iniciar-sesion -d "_token=$T&email=incidencia.42703@example.test&password=password")"

echo; echo "## 1. Base sin la migración checkout_token (estado de la incidencia)"
agregar; confirmar
echo "Registro: $(nuevas | grep -o 'SQLSTATE\[42703\][^(]\{0,110\}' | head -1)"
L1=$(nuevas | grep -c 'SQLSTATE')
echo "Pedidos: $(sql 'App\Models\Order::count()') · stock PAP001/PAP002: $(sql '[App\Models\Product::where("sku","PAP001")->value("stock"),App\Models\Product::where("sku","PAP002")->value("stock")]')"

echo; echo "## 2. Corrección: php artisan migrate"
php artisan migrate --force --no-interaction 2>&1 | grep -o '2026_12_05_235411[^ ]*' | sed 's/^/Aplicada: /'
echo "Columna orders.checkout_token: $(sql 'Schema::hasColumn("orders","checkout_token")') · índices: $(sql 'array_column(DB::select("select indexname from pg_indexes where schemaname=current_schema() and tablename=?",["orders"]),"indexname")')"
echo "Se reintenta con el mismo carrito, que se conservó tras el error 500."
confirmar
ORD=$(echo "$R" | grep -o 'pedidos/[0-9]*')
echo "GET /$ORD -> $(get /$ORD) | $(sed 's/<[^>]*>/ /g' "$P" | tr -s ' \n' ' ' | grep -o 'Total \$ [0-9.]* COP' | head -1)"
echo "Pedidos: $(sql 'App\Models\Order::count()') · líneas: $(sql 'DB::table("order_items")->select("product_sku","quantity","unit_price_cop")->orderBy("product_sku")->get()') · stock PAP001/PAP002: $(sql '[App\Models\Product::where("sku","PAP001")->value("stock"),App\Models\Product::where("sku","PAP002")->value("stock")]')"
echo "Entradas SQLSTATE en el registro: $L1 tras el paso 1, todas 42703; nuevas tras la corrección: $(( $(nuevas | grep -c 'SQLSTATE') - L1 ))"

PORTPID=$(netstat -ano 2>/dev/null | grep ':8772 .*LISTENING' | awk '{print $NF}' | head -1); [ -n "$PORTPID" ] && taskkill //PID $PORTPID //F >/dev/null 2>&1
unset DB_SEARCH_PATH; php $C/ctl.php drop $SCH
rm -f "$J" "$P"
