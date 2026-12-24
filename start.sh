#!/bin/bash
docker start tender-db
until docker exec tender-db mysqladmin ping -h 127.0.0.1 -uroot -psecret --silent; do sleep 2; done
/usr/bin/php -S 0.0.0.0:8000