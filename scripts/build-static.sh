#!/usr/bin/env bash
# Genera la web estática (demo-static/) a partir del WordPress local y un
# zip listo para subir por FTP a la raíz de un dominio o subdominio.
# Requiere el WordPress local sirviendo en http://127.0.0.1:8080.
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
SRC=http://127.0.0.1:8080
OUT="$ROOT/demo-static"
THEME="$ROOT/wp-content/themes/sala-svq"

rm -rf "$OUT" && mkdir -p "$OUT" && cd "$OUT"
wget -q --mirror --convert-links --adjust-extension --page-requisites --no-host-directories \
  --reject-regex '\?p=|wp-json|xmlrpc|wp-login|wp-admin|/feed/|\?cat=|\?asunto=' \
  "$SRC/" "$SRC/entradas/" "$SRC/historico/" || true
rm -rf categoria impro humor escena musica sesiones
find . -name 'main.css?ver=*' -exec sh -c 'mv "$1" "$(dirname "$1")/main.css"' _ {} \;
find . -name 'main.js?ver=*' -exec sh -c 'mv "$1" "$(dirname "$1")/main.js"' _ {} \;
find . -name '*\?*' -delete
grep -rl '%3Fver' --include=*.html . | xargs -r sed -i -E 's/(main\.(css|js))%3Fver=[0-9.]+(\.css)?/\1/g'

# Recursos que wget no descubre (los pide el JS o el CSS).
T=wp-content/themes/sala-svq/assets/img
mkdir -p $T/mascota $T/brand $T/carteles
cp "$THEME"/assets/img/mascota/*.png $T/mascota/
cp "$THEME"/assets/img/brand/logo-bn.svg $T/brand/
cp "$THEME"/assets/img/carteles/* $T/carteles/
cp "$THEME"/assets/img/grano.png $T/
mkdir -p $T/partners && cp "$THEME"/assets/img/partners/*.png $T/partners/
cp "$THEME"/static/enviar.php ./enviar.php

# Quita de <head> todo lo que apunta al WordPress local (API, feeds, emoji).
python3 - <<'PY'
import re, pathlib
for f in pathlib.Path('.').rglob('*.html'):
    s = f.read_text(encoding='utf-8')
    s = re.sub(r'<link[^>]*127\.0\.0\.1[^>]*>\s*', '', s)
    s = re.sub(r'<script[^>]*>[^<]*(wp-emoji|wpemoji|_wpemojiSettings)[\s\S]*?</script>\s*', '', s)
    s = re.sub(r'<script[^>]*id="wp-emoji[^"]*"[^>]*>[\s\S]*?</script>\s*', '', s)
    s = re.sub(r'<style[^>]*id="wp-emoji-styles[^"]*"[^>]*>[\s\S]*?</style>\s*', '', s)
    s = s.replace('http://127.0.0.1:8080', '')
    f.write_text(s, encoding='utf-8')
PY
find . -type d -empty -delete

# Apache (Hostinger y la mayoría de FTP): redirecciones y caché.
cat > .htaccess <<'HT'
DirectoryIndex index.html
Options -Indexes
RewriteEngine On
RewriteRule ^(impro|humor|escena|musica|sesiones)/?$ /agenda/?cat=$1 [R=301,L]
<IfModule mod_expires.c>
  ExpiresActive On
  ExpiresByType image/png "access plus 30 days"
  ExpiresByType image/jpeg "access plus 30 days"
  ExpiresByType image/svg+xml "access plus 30 days"
  ExpiresByType text/css "access plus 1 day"
  ExpiresByType application/javascript "access plus 1 day"
</IfModule>
HT

cd "$ROOT" && rm -f sala-svq-web.zip && (cd "$OUT" && zip -qr "$ROOT/sala-svq-web.zip" . -x 'vercel.json')
echo "Listo: $OUT y $ROOT/sala-svq-web.zip"

# Rama web-ftp: solo la web lista para subir. En GitHub, "Code → Download ZIP"
# de esa rama da siempre la última versión.
if [ "${PUBLICAR_RAMA:-1}" = "1" ]; then
  git add -A demo-static && git commit -q -m "Regenera web estática" || true
  git subtree split --prefix=demo-static -b web-ftp-tmp >/dev/null
  git push -q -f origin web-ftp-tmp:web-ftp && git branch -D web-ftp-tmp >/dev/null
  echo "Rama web-ftp actualizada"
fi
