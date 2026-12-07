#!/usr/bin/env bash
# Prueba integral HTTP contra php artisan serve (127.0.0.1:8771), SQLite sintética, datos sintéticos.
# Uso: bash e2e.sh <ruta_sqlite> <raiz_app>
set -u
DB=$1; ROOT=$2
BASE=http://127.0.0.1:8771
JG=$(mktemp); JC=$(mktemp); JA=$(mktemp); JN=$(mktemp); P=$(mktemp)
PASS=0; FAIL=0
q () { php -r '$p=new PDO("sqlite:".$argv[1]); $r=$p->query($argv[2])->fetchColumn(); echo $r===false?"":$r;' "$DB" "$1"; }
csrf () { grep -o 'name="_token" value="[^"]*"' "$P" | head -1 | sed 's/.*value="//;s/"$//'; }
get () { curl -s -o "$P" -w '%{http_code} %{redirect_url}' -b "$1" -c "$1" "$BASE$2"; }
post () { local jar=$1 url=$2; shift 2; curl -s -o "$P" -w '%{http_code} %{redirect_url}' -b "$jar" -c "$jar" -X POST "$BASE$url" "$@"; }
text () { sed 's/<[^>]*>/ /g' "$P" | tr -s ' \n\t' ' '; }
check () { # id descripcion esperado observado
  if [[ "$4" == *"$3"* ]]; then PASS=$((PASS+1)); echo "APROBADO  $1 · $2 · esperado [$3] · observado [$4]";
  else FAIL=$((FAIL+1)); echo "FALLIDO   $1 · $2 · esperado [$3] · observado [$4]"; fi; }
pid () { q "select id from products where sku='$1'"; }
fmt () { php -r 'echo number_format((int)$argv[1],0,",",".");' "$1"; }
stock () { q "select stock from products where sku='$1'"; }

echo "# Prueba integral HTTP · $(date -Iseconds)"
# --- Navegación pública (T05/T12/QA-01/QA-04/QA-20 parcial)
R=$(get "$JG" /); check QA-01 "GET / muestra catálogo KICF, no bienvenida Laravel" "200" "$R $(grep -c 'Laravel' "$P") menciones Laravel"
check QA-01b "Inicio sin plantilla de bienvenida" "0 menciones" "$(grep -ci 'laravel.com/docs' "$P") menciones"
R=$(get "$JG" /catalogo); check T05 "GET /catalogo" "200" "$R"
check QA-20a "Catálogo: imágenes con texto alternativo" "sin img sin alt" "$( [ "$(grep -o '<img[^>]*>' "$P" | grep -vc 'alt=')" = 0 ] && echo 'sin img sin alt' || echo 'hay img sin alt')"
check QA-20b "Viewport móvil declarado" "width=device-width" "$(grep -o 'width=device-width' "$P" | head -1)"
BAD=0; MISSING=""
for i in $(seq -w 1 20); do SKU=PAP0$i; [ ${#SKU} -gt 6 ] && SKU=PAP$i
  R=$(get "$JG" /catalogo/$SKU); IMG=$(grep -o '<img[^>]*src="[^"]*"' "$P" | grep -o 'src="[^"]*"' | head -1 | sed 's/src="//;s/"$//')
  IC=$(curl -s -o /dev/null -w '%{http_code}' "$IMG")
  ALT=$(grep -o '<img[^>]*alt="[^"]\+"' "$P" | head -1 | wc -l)
  [[ "$R" == 200* && "$IC" == 200 && "$ALT" == 1 ]] || { BAD=$((BAD+1)); MISSING="$MISSING $SKU($R/$IC/$ALT)"; }
done
check QA-04 "Detalle de PAP001–PAP020 con imagen 200 y alt" "0 fallos" "$BAD fallos$MISSING"
R=$(get "$JG" /catalogo/NOEXISTE); check T05b "SKU inexistente" "404" "$R"
R=$(get "$JG" /creditos-imagenes); check T05c "Créditos de imágenes" "200" "$R"
R=$(get "$JG" /demo/livewire); check T12 "Demo Livewire en entorno local" "200" "$R"
check T12b "Livewire carga sus scripts" "livewire" "$(grep -o 'livewire[^"]*\.js' "$P" | head -1 | cut -c1-8)"

# --- Carrito como invitado (T07)
P1=$(pid PAP001); S1=$(stock PAP001); PR1=$(q "select price_cop from products where sku='PAP001'")
get "$JG" /catalogo/PAP001 >/dev/null; T=$(csrf)
for v in 0 -1 1.5 abc; do R=$(post "$JG" /carrito -d "_token=$T&product_id=$P1&quantity=$v" -H "Referer: $BASE/catalogo/PAP001"); get "$JG" /carrito >/dev/null
  check QA-09 "Cantidad inválida '$v' rechazada, carrito vacío" "302 carrito sin PAP001" "$(echo $R | cut -d' ' -f1) carrito $( [ "$(text | grep -c PAP001)" = 0 ] && echo sin || echo con) PAP001"; done
R=$(post "$JG" /carrito -d "_token=$T&product_id=$P1&quantity=$((S1+1))" -H "Referer: $BASE/catalogo/PAP001")
check QA-10 "Cantidad > stock ($((S1+1)) > $S1) rechazada y stock intacto" "stock $S1" "$(echo $R | cut -d' ' -f1) stock $(stock PAP001)"
R=$(post "$JG" /carrito -d "_token=$T&product_id=$P1&quantity=1&price_cop=1" -H "Referer: $BASE/catalogo/PAP001")
get "$JG" /carrito >/dev/null
check QA-08/12 "Añadir 1 unidad ignorando price_cop=1 manipulado" "$(fmt $PR1)" "$(text | grep -o 'Total \$ [0-9.]* COP' | head -1)"
R=$(post "$JG" /carrito -d "_token=$T&product_id=$P1&quantity=$S1" -H "Referer: $BASE/catalogo/PAP001")
get "$JG" /carrito >/dev/null
check QA-11 "Acumulado 1+$S1 supera stock y se rechaza" "Total \$ $(fmt $PR1) COP" "$(text | grep -o 'Total \$ [0-9.]* COP' | head -1)"
P2=$(pid PAP002); PR2=$(q "select price_cop from products where sku='PAP002'")
post "$JG" /carrito -d "_token=$T&product_id=$P2&quantity=3" -H "Referer: $BASE/catalogo/PAP002" >/dev/null
get "$JG" /carrito >/dev/null; T=$(csrf)
EXP=$((PR1*1 + PR2*3)); check QA-13 "Total = 1×PAP001 + 3×PAP002 = $EXP" "$(fmt $EXP)" "$(text | grep -o 'Total \$ [0-9.]* COP' | head -1)"
R=$(curl -s -o "$P" -w '%{http_code}' -b "$JG" -c "$JG" -X POST "$BASE/carrito/PAP002" -d "_token=$T&_method=PUT&quantity=2" -H "Referer: $BASE/carrito"); get "$JG" /carrito >/dev/null; T=$(csrf)
EXP=$((PR1 + PR2*2)); check T07a "Actualizar PAP002 a 2 unidades" "$(fmt $EXP)" "$(text | grep -o 'Total \$ [0-9.]* COP' | head -1)"
R=$(get "$JG" /pedido); check QA-14 "Invitado intenta confirmar: redirección a login" "302 $BASE/iniciar-sesion" "$R"
R=$(post "$JG" /pedido -d "_token=$T"); check QA-14b "POST /pedido como invitado" "302 $BASE/iniciar-sesion" "$R"

# --- Autenticación (T04/P08)
get "$JN" /registro >/dev/null; T=$(csrf)
R=$(post "$JN" /registro -d "_token=$T&name=Cliente Integral&email=cliente.integral@example.test&password=ClaveSintetica-2026&password_confirmation=ClaveSintetica-2026" -H "Referer: $BASE/registro")
check P08a "Registro con correo ya existente rechazado" "302 $BASE/registro" "$R"
get "$JN" /iniciar-sesion >/dev/null; T=$(csrf)
R=$(post "$JN" /iniciar-sesion -d "_token=$T&email=cliente.integral@example.test&password=incorrecta" -H "Referer: $BASE/iniciar-sesion")
check P08b "Inicio de sesión con contraseña incorrecta" "302 $BASE/iniciar-sesion" "$R"
R=$(get "$JN" /pedido); check P08c "Sigue sin sesión tras fallo" "302" "$R"
NU0=$(q "select count(*) from users")
get "$JG" /registro >/dev/null; T=$(csrf); MAIL="nuevo.integral.$(date +%s)@example.test"
R=$(post "$JG" /registro -d "_token=$T&name=Comprador Integral&email=$MAIL&password=ClaveSintetica-2026&password_confirmation=ClaveSintetica-2026")
check P08d "Registro nuevo conserva el carrito de invitado" "302" "$R usuarios $NU0->$(q "select count(*) from users")"
check P08e "Contraseña almacenada como hash" "\$2y\$" "$(q "select substr(password,1,4) from users where email='$MAIL'")"

# --- Confirmación de pedido (T07/QA-17/QA-18 parcial)
R=$(get "$JG" /pedido); TOK=$(grep -o 'name="checkout_token" value="[^"]*"' "$P" | sed 's/.*value="//;s/"$//'); T=$(csrf)
check T07b "GET /pedido autenticado muestra resumen" "200" "$R total $(text | grep -o 'Total \$ [0-9.]* COP' | head -1)"
SA=$(stock PAP001); SB=$(stock PAP002); N0=$(q "select count(*) from orders")
R=$(post "$JG" /pedido -d "_token=$T&checkout_token=$TOK"); ORD=$(echo "$R" | grep -o 'pedidos/[0-9]*')
check T07c "Confirmar pedido descuenta stock" "PAP001 $((SA-1)) PAP002 $((SB-2)) pedidos $((N0+1))" "$R PAP001 $(stock PAP001) PAP002 $(stock PAP002) pedidos $(q "select count(*) from orders")"
check T07d "Líneas persistidas con precio de BD: 1×PAP001 + 2×PAP002" "$((PR1 + PR2*2))" "$(q "select sum(quantity*unit_price_cop) from order_items where order_id=${ORD#pedidos/}")"
R=$(post "$JG" /pedido -d "_token=$T&checkout_token=$TOK")
check T07e "Reenvío del mismo token no duplica (idempotencia)" "pedidos $((N0+1)) PAP001 $((SA-1))" "$R pedidos $(q "select count(*) from orders") PAP001 $(stock PAP001)"
R=$(get "$JG" /$ORD); check T07f "Dueño ve su pedido" "200" "$R"
get "$JC" /iniciar-sesion >/dev/null; T=$(csrf)
R=$(post "$JC" /iniciar-sesion -d "_token=$T&email=cliente.integral@example.test&password=password"); check P08f "Inicio de sesión cliente" "302" "$R"
R=$(get "$JC" /$ORD); check T07g "Otro cliente no ve el pedido ajeno" "404" "$R"
# QA-17: stock cambia entre abrir la confirmación y confirmarla
P3=$(pid PAP003); get "$JC" /catalogo/PAP003 >/dev/null; T=$(csrf)
post "$JC" /carrito -d "_token=$T&product_id=$P3&quantity=2" -H "Referer: $BASE/catalogo/PAP003" >/dev/null
R=$(get "$JC" /pedido); TOK=$(grep -o 'name="checkout_token" value="[^"]*"' "$P" | sed 's/.*value="//;s/"$//'); T=$(csrf); N0=$(q "select count(*) from orders")
check QA-17a "Resumen abierto con 2× PAP003 y token" "200 con token" "$(echo $R|cut -d' ' -f1) $( [ -n "$TOK" ] && echo con token)"
php -r '$p=new PDO("sqlite:".$argv[1]); $p->exec("update products set stock=1 where sku=\"PAP003\"");' "$DB"
R=$(post "$JC" /pedido -d "_token=$T&checkout_token=$TOK" -H "Referer: $BASE/pedido"); R2=$(get "$JC" /carrito)
check QA-17b "Stock baja a 1 antes de confirmar: rechazo informado, sin pedido" "pedidos $N0 stock 1" "$(echo $R|cut -d' ' -f1) pedidos $(q "select count(*) from orders") stock $(stock PAP003) msg: $(text | grep -o '[^.]*Quedan [0-9]* unidad[^.]*' | head -1)"

# --- Administración (T04/P13, QA-15/QA-16)
R=$(get "$JN" /administracion/productos); check QA-15a "Invitado en panel admin" "302 $BASE/iniciar-sesion" "$R"
R=$(get "$JC" /administracion/productos); check QA-15b "Cliente en panel admin (GET)" "403" "$R"
get "$JC" / >/dev/null; T=$(csrf)
R=$(post "$JC" /administracion/productos -d "_token=$T&sku=HACK01&name=X&category_id=1&color=a&material=b&description=c&price_cop=1&stock=1"); check QA-15c "Cliente POST admin" "403 sin HACK01" "$(echo $R|cut -d' ' -f1) $( [ -z "$(q "select id from products where sku='HACK01'")" ] && echo sin || echo con) HACK01"
check QA-15d "Cliente no ve enlace Administración" "0" "$(grep -c 'administracion/productos' "$P")"
get "$JA" /iniciar-sesion >/dev/null; T=$(csrf); post "$JA" /iniciar-sesion -d "_token=$T&email=admin.integral@example.test&password=password" >/dev/null
R=$(get "$JA" /); check QA-16a "Admin ve enlace Administración" "1" "$(grep -c 'administracion/productos"' "$P")"
R=$(get "$JA" /administracion/productos); T=$(csrf); check QA-16b "Admin abre panel" "200" "$R"
CAT=$(q "select id from categories order by id limit 1")
R=$(post "$JA" /administracion/productos -d "_token=$T&sku=QA-INT-001&name=Libreta integral&category_id=$CAT&color=Verde&material=Papel&description=Prueba integral&price_cop=3500&stock=2" -H "Referer: $BASE/administracion/productos")
check QA-16c "Admin crea producto válido" "302 QA-INT-001" "$(echo $R|cut -d' ' -f1) $(q "select sku from products where sku='QA-INT-001'")"
R=$(get "$JG" /catalogo/QA-INT-001); check QA-16d "Producto nuevo visible en catálogo" "200" "$R"
N=$(q "select count(*) from products")
for bad in "sku=QA-INT-001&price_cop=3500&stock=2" "sku=QA-INT-002&price_cop=0&stock=2" "sku=QA-INT-003&price_cop=3500&stock=-1" "sku=QA%20INT&price_cop=3500&stock=2"; do
  post "$JA" /administracion/productos -d "_token=$T&$bad&name=Inv&category_id=$CAT&color=V&material=P&description=D" -H "Referer: $BASE/administracion/productos" >/dev/null
done
check QA-16e "Duplicado, precio 0, stock negativo y SKU con espacio rechazados" "productos $N" "productos $(q "select count(*) from products")"
# retiro de producto con historial
OI0=$(q "select count(*) from order_items where product_id=$P1")
get "$JA" /administracion/productos >/dev/null; T=$(csrf)
R=$(curl -s -o "$P" -w '%{http_code}' -b "$JA" -c "$JA" -X POST "$BASE/administracion/productos/$P1" -d "_token=$T&_method=DELETE")
check QA-16f "Retiro lógico PAP001 conserva historial" "deleted_at set, líneas $OI0" "$( [ -n "$(q "select deleted_at from products where id=$P1")" ] && echo 'deleted_at set'), líneas $(q "select count(*) from order_items where product_id=$P1")"
R=$(get "$JG" /catalogo/PAP001); check QA-16g "Ficha retirada devuelve 404" "404" "$R"
R=$(get "$JG" /$ORD); R=$(get "$JG" /$ORD); check QA-16h "Pedido histórico sigue visible para su dueño" "200" "$R $(text | grep -o 'PAP001' | head -1)"
get "$JA" /administracion/productos >/dev/null; T=$(csrf)
post "$JA" /administracion/productos -d "_token=$T&sku=PAP001&name=Reuso&category_id=$CAT&color=V&material=P&description=D&price_cop=10&stock=1" >/dev/null
check QA-16i "SKU retirado sigue reservado" "1" "$(q "select count(*) from products where sku='PAP001'")"
get "$JC" /catalogo/PAP004 >/dev/null; T=$(csrf)
R=$(post "$JC" /carrito -d "_token=$T&product_id=$P1&quantity=1" -H "Referer: $BASE/catalogo/PAP004"); check QA-16j "No se puede añadir producto retirado al carrito" "302" "$R"
get "$JC" /carrito >/dev/null; check QA-16k "Carrito sin producto retirado" "0" "$(text | grep -c 'PAP001')"
# Cierre de sesión
get "$JC" / >/dev/null; T=$(csrf); R=$(post "$JC" /cerrar-sesion -d "_token=$T"); R2=$(get "$JC" /pedido)
check P08g "Cerrar sesión invalida acceso" "302 $BASE/iniciar-sesion" "$R2"
R=$(curl -s -o /dev/null -w '%{http_code}' -X POST "$BASE/carrito" -d "product_id=$P2&quantity=1"); check SEC-CSRF "POST sin token CSRF" "419" "$R"
echo; echo "RESUMEN: $PASS aprobados, $FAIL fallidos"
rm -f "$JG" "$JC" "$JA" "$JN" "$P"
