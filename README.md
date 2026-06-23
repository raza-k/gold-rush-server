# GoldRush:Battles Server
This is a licensed software. Please contact [@naveed125](https://github.com/naveed125) for more information.

## Initial docker setup
```
NOTE: On windows machines change CRLF -> LF for container/entrypoint.sh
```
1. docker-compose pull
2. docker-compose build app
3. docker-compose up -d --force-recreate
4. docker exec -it gold-rush-server_app_1 composer install

## Setup database
1. docker exec -it gold-rush-server_app_1 sh
2. cd schmea
3. /app/vendor/bin/phinx migrate -d 20221009175634

## Test local setup
```
curl -i -H "host: api.goldrushbattles.com" localhost/status
```

## Running CLI tasks
The task must be defined in /src/Tasks, and must be added to the `commands` array in /admin/src/settings.php
```
# php /app/admin/public/index.php InboxExpungeTask
```
