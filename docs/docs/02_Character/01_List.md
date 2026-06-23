# GET /character/list

Get list of characters for the player

## Request

```bash
curl --request GET \
  --url http://api.goldrushbattles.com/character/list \
  --header 'authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.... ' \
  --header 'x-api-key: NNFkm341ktSXAoV89eYw6bl4mpU3oMvL'
```

## Response

```
{
    "success": true,
    "characters" : [
      {
        "id": 1,
        "active": true,
        "gold": 125,
        "level": 1
      }
    ]
}
```

