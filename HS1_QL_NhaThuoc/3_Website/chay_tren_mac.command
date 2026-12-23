#!/bin/bash
# Bam dup file nay tren Mac (can XAMPP da cai va MySQL dang bat).
cd "$(dirname "$0")"
XM=/Applications/XAMPP/xamppfiles
PHP="$XM/bin/php"; [ -x "$PHP" ] || PHP="$(command -v php)"
MYSQL="$XM/bin/mysql"; [ -x "$MYSQL" ] || MYSQL="$(command -v mysql)"
[ -z "$PHP" ] && { echo "Chua co PHP. Hay cai XAMPP truoc."; read -p "Enter de thoat"; exit 1; }
echo "Nap co so du lieu QL_NhaThuoc (xoa va tao lai CSDL nay neu da co)..."
cat ../2_Database/01_tao_bang.sql ../2_Database/02_du_lieu_mau.sql | "$MYSQL" -uroot || { echo "Khong nap duoc. Bat MySQL trong XAMPP roi chay lai."; read -p "Enter de thoat"; exit 1; }
IP=$(ipconfig getifaddr en0 2>/dev/null)
echo "Mo tren Mac:    http://localhost:8080"
[ -n "$IP" ] && echo "Mo tren iPhone: http://$IP:8080  (cung Wi-Fi)"
open http://localhost:8080 2>/dev/null
cd public && exec "$PHP" -S 0.0.0.0:8080
