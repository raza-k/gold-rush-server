# CRON
```
0 9 * * * docker exec -i app bash -c "php /app/admin/public/index.php InboxExpungeTask" > /tmp/inbox-expunge.log 2>&1
0 11 * * * docker system prune -af > /tmp/docker-system-prune.log 2>&1
```
