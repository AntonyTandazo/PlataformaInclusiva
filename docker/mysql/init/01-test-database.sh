#!/bin/sh
# Creates an isolated database for the automated test suite.
# Runs only when the MySQL data directory is initialized for the first time.
set -e

mysql -uroot -p"$MYSQL_ROOT_PASSWORD" <<-EOSQL
	CREATE DATABASE IF NOT EXISTS conecta_test
		CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
	GRANT ALL PRIVILEGES ON conecta_test.* TO '${MYSQL_USER}'@'%';
	FLUSH PRIVILEGES;
EOSQL
