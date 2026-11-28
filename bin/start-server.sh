#!/bin/sh
# Menyalakan seluruh layanan situs di server userspace (tanpa root):
#   MariaDB (3307) -> PHP server (8123, banyak worker) -> Cloudflare Tunnel.
# Aman dijalankan berulang: hanya menyalakan yang belum hidup.
#   start-server.sh          nyalakan yang mati lalu selesai
#   start-server.sh watch    pantau terus, nyalakan ulang bila ada yang mati
#   start-server.sh status   tampilkan status
D=${DESA_DIR:-/opt/data/desa-marga-mulya}
. "$D/env.sh"
mkdir -p "$D/logs" "$D/run" "$D/sessions"

hidup_db()  { "$R/usr/bin/mariadb-admin" --no-defaults -S "$D/run/mysql.sock" -uroot ping >/dev/null 2>&1; }
hidup_web() { curl -s -o /dev/null -m 5 http://127.0.0.1:8123/assets/img/tanda.svg; }
hidup_cf()  { pgrep -f "$D/bin/cloudflared" >/dev/null 2>&1; }

nyalakan() {
  if ! hidup_db; then
    echo "[start] mariadb"
    rm -f "$D/run/mysql.sock"
    setsid nohup "$R/usr/sbin/mariadbd" --no-defaults --basedir="$R/usr" --datadir="$D/db" \
      --socket="$D/run/mysql.sock" --bind-address=127.0.0.1 --port=3307 --pid-file="$D/run/mariadb.pid" \
      --lc-messages-dir="$R/usr/share/mysql" >> "$D/logs/mariadb.log" 2>&1 < /dev/null &
    i=0; while ! hidup_db && [ $i -lt 30 ]; do sleep 1; i=$((i+1)); done
  fi
  if ! hidup_web; then
    echo "[start] php"
    pkill -f "php8.4 -S 127.0.0.1:8123" 2>/dev/null; sleep 1
    cd "$D/app" && PHP_CLI_SERVER_WORKERS=8 setsid nohup php8.4 -S 127.0.0.1:8123 -t public public/router.php \
      >> "$D/logs/php.log" 2>&1 < /dev/null &
    sleep 2
  fi
  if ! hidup_cf && [ -x "$D/start-tunnel.sh" ]; then
    echo "[start] cloudflared"
    setsid nohup "$D/start-tunnel.sh" >> "$D/logs/cloudflared-named.log" 2>&1 < /dev/null &
  fi
}

case "$1" in
  status)
    hidup_db  && echo "mariadb    : hidup" || echo "mariadb    : MATI"
    hidup_web && echo "php (8123) : hidup" || echo "php (8123) : MATI"
    hidup_cf  && echo "cloudflared: hidup" || echo "cloudflared: MATI" ;;
  watch)
    if [ -f "$D/run/watch.pid" ] && kill -0 "$(cat "$D/run/watch.pid")" 2>/dev/null; then echo "watcher sudah jalan"; exit 0; fi
    echo $$ > "$D/run/watch.pid"
    while true; do nyalakan >> "$D/logs/watch.log" 2>&1; sleep 20; done ;;
  *)
    nyalakan
    # Jalankan watcher di latar belakang bila belum ada.
    setsid nohup "$0" watch >/dev/null 2>&1 < /dev/null &
    sleep 1; "$0" status ;;
esac
