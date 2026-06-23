# GET /inbox/fetch/\<character id>/\<offset>/\<length>

Fetch a batch of messages for a given character with offset and length for pagination. Also returns time to collect the daily reward which is implement as a special message on the top of inbox.

## Request

```bash
curl --request GET \
  --url https://api.goldrushbattles.com/inbox/fetch/4/0/15 \
  --header 'authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.' \
  --header 'x-api-key: NNFkm341ktSXAoV89eYw6bl4mpU3oMvL'
```

## Response

```
{
  "success": true,
  "total": 3,
  "unread": 3,
  "collect": 0,
  "messages": [
    {
      "id": 14,
      "type": "normal",
      "subject": "New Bundle Available",
      "content": "ok this is great",
      "action": null,
      "read": 0,
      "sent": 1567044770
    },
    {
      "id": 13,
      "type": "battle",
      "subject": "This is a test",
      "content": "Ok i get it test",
      "action": null,
      "read": 0,
      "sent": 1567044584
    },
    {
      "id": 12,
      "type": "normal",
      "subject": "Welcome to Gold Rush:Battles",
      "content": "Hello and welcome to gold rush battles.Use the collect button above to get free gold, and don't forget to come back everyday to get your free gold. Reminder: Save your account by adding your email in the account settings.We look forward to playing with you.- GoldRush:Battles Team",
      "action": null,
      "read": 0,
      "sent": 1566604039
    }
  ]
}
```

