#!/usr/bin/env bash
# Prueba de humo HTTP de T07 contra php artisan serve (127.0.0.1:8017) con datos sintéticos.
# Uso: bash humo.sh  (cwd = raíz Laravel preparada con SQLite nueva y KicfCatalogSeeder)
set -u
BASE=http://127.0.0.1:8017
J1=$(mktemp); J2=$(mktemp); P=$(mktemp)
csrf () { grep -o 'name="_token" value="[^"]*"' "$P" | head -1 | sed 's/.*value="//;s/"$//'; }
get () { curl -s -o "$P" -w '%{http_code} %{redirect_url}' -b "$1" -c "$1" "$BASE$2"; }
post () { local jar=$1 url=$2; shift 2; curl -s -o "$P" -w '%{http_code} %{redirect_url}' -b "$jar" -c "$jar" -X POST "$BASE$url" "$@"; }
main_text () { sed -n '/<main/,/<\/main>/p' "$P" | sed 's/<[^>]*>/ /g' | tr -s ' \n' ' '; }
stock () { php artisan tinker --execute "echo App\\Models\\Product::where('sku','$1')->value('stock');" 2>/dev/null | tail -1; }
pedidos () { php artisan tinker --execute 'echo App\Models\Order::count();' 2>/dev/null | tail -1; }

echo "H01 GET / -> $(get "$J1" /)"
echo "H02 GET /catalogo -> $(get "$J1" /catalogo)"
echo "H03 GET /catalogo/PAP001 -> $(get "$J1" /catalogo/PAP001) | stock inicial PAP001=$(stock PAP001)"
PID=$(grep -o 'name="product_id" value="[0-9]*"' "$P" | head -1 | sed 's/.*value="//;s/"$//'); T=$(csrf)
echo "    product_id de PAP001 en el formulario: $PID"
R=$(post "$J1" /carrito -d "_token=$T&product_id=$PID&quantity=0" -H "Referer: $BASE/catalogo/PAP001"); get "$J1" /carrito >/dev/null
echo "H04 POST /carrito cantidad 0 -> $R | líneas PAP001 en carrito: $(main_text | grep -o 'PAP001' | wc -l)"
R=$(post "$J1" /carrito -d "_token=$T&product_id=$PID&quantity=51" -H "Referer: $BASE/catalogo/PAP001"); get "$J1" /catalogo/PAP001 >/dev/null
echo "H05 POST /carrito cantidad 51 (stock 50) -> $R | mensaje: $(main_text | grep -o 'Solo hay [0-9]* unidades[^.]*')"
echo "H06 POST /carrito cantidad 2 -> $(post "$J1" /carrito -d "_token=$T&product_id=$PID&quantity=2" -H "Referer: $BASE/catalogo/PAP001")"
echo "H07 GET /carrito -> $(get "$J1" /carrito) | $(main_text | grep -o 'Total \$ [0-9.]* COP')"
echo "H08 GET /pedido sin sesión -> $(get "$J1" /pedido)"
get "$J1" /registro >/dev/null; T=$(csrf); MAIL="inspector.t07.$(date +%s)@example.test"
echo "H09 POST /registro (correo sintético) -> $(post "$J1" /registro -d "_token=$T&name=Cliente Sintetico&email=$MAIL&password=ClaveSintetica-2026&password_confirmation=ClaveSintetica-2026")"
echo "H10 GET /pedido tras registro -> $(get "$J1" /pedido) | $(main_text | grep -o 'Total \$ [0-9.]* COP' | head -1)"
T=$(csrf); TOK=$(grep -o 'name="checkout_token" value="[^"]*"' "$P" | sed 's/.*value="//;s/"$//')
S0=$(stock PAP001); N0=$(pedidos)
R=$(post "$J1" /pedido -d "_token=$T&checkout_token=$TOK"); ORD=$(echo "$R" | grep -o 'pedidos/[0-9]*')
echo "H11 POST /pedido -> $R | stock PAP001 $S0 -> $(stock PAP001) | pedidos $N0 -> $(pedidos)"
echo "H12 GET /$ORD (dueño) -> $(get "$J1" /$ORD) | $(main_text | grep -o 'Pedido confirmado[^.]*\.' | head -1) | PAP001 visible: $(main_text | grep -c PAP001)"
echo "H13 Reenvío del mismo token -> $(post "$J1" /pedido -d "_token=$T&checkout_token=$TOK") | stock PAP001=$(stock PAP001) | pedidos=$(pedidos)"
get "$J2" /registro >/dev/null; T2=$(csrf); MAIL2="otro.t07.$(date +%s)@example.test"
post "$J2" /registro -d "_token=$T2&name=Otro Cliente&email=$MAIL2&password=ClaveSintetica-2026&password_confirmation=ClaveSintetica-2026" >/dev/null
echo "H14 GET /$ORD con otro cliente -> $(get "$J2" /$ORD)"
rm -f "$J1" "$J2" "$P"
