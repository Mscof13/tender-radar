#!/bin/bash
set -e

if ! /usr/bin/php -m 2>/dev/null | grep -q pdo_mysql; then
  sudo apt update || true
  sudo apt install -y php-cli php-mysql
fi

docker rm -f tender-db || true
docker run --name tender-db -e MYSQL_ROOT_PASSWORD=secret -e MYSQL_DATABASE=tender_radar -p 3306:3306 -d mysql:8

until docker exec tender-db mysqladmin ping -h 127.0.0.1 -uroot -psecret --silent; do sleep 2; done

docker exec -i tender-db mysql -uroot -psecret --default-character-set=utf8mb4 tender_radar < schema.sql
/usr/bin/php seed.php