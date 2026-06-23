# GET /arena/reward-info/\<arena>/\<character id>

Returns reward info for a given arena

## Request

```bash
curl --request GET \
  --url https://api.goldrushbattles.com/arena/reward-info/3/39 \
  --header 'authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...' \
  --header 'x-api-key: NNFkm341ktSXAoV89eYw6bl4mpU3oMvL' 
```

## Response

```
{
  "success": true,
  "title": "Arena Rewards",
  "message": "Receive 10000 gold when you reach Warm Springs in the current season."
}
```


