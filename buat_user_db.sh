#!/bin/sh
# Membuat user database berhak minimum (least privilege) saat database pertama kali dibuat.
# Nilainya dibaca dari environment variable, bukan ditulis di sini.
mysql -uroot -p"$MYSQL_ROOT_PASSWORD" <<EOF
CREATE USER IF NOT EXISTS '$DB_APP_USER'@'%' IDENTIFIED BY '$DB_APP_PASSWORD';
GRANT SELECT, INSERT, UPDATE, DELETE ON $MYSQL_DATABASE.* TO '$DB_APP_USER'@'%';
FLUSH PRIVILEGES;
EOF