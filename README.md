Laravel Docker Environment – Developer Guide

This document explains how to work with the Docker environment for this Laravel project—from starting the services to running migrations, queues, and accessing logs.

🚀 Getting Started

1. Start the project
   docker-compose up -d

This will start:

PHP (FPM)

Nginx

MySQL

Redis

Horizon / Queue Worker (if enabled)

Your Laravel application is available at:

http://localhost:8000

🛑 Stop the containers
docker-compose down

This stops and removes all containers, but keeps your database data.

If you want to remove everything including DB data:

docker-compose down -v

🔁 Rebuild after making Dockerfile changes
docker-compose build --no-cache
docker-compose up -d

🗄 Running Artisan Commands

You must run artisan inside the PHP container:

docker exec -it laravel-php bash

Then:

php artisan migrate
php artisan cache:clear
php artisan config:clear
php artisan route:cache
php artisan storage:link

You can also run artisan without entering the container:

docker exec laravel-php php artisan migrate

🛢 Database Access

To access the MySQL container shell:

docker exec -it laravel-mysql bash

To log in to MySQL:

mysql -u user -puser laraveldocker

🔍 View Container Logs
PHP logs:
docker logs laravel-php

Nginx logs:
docker logs laravel-nginx

MySQL logs:
docker logs laravel-mysql

Horizon logs:
docker logs laravel-horizon
