# POST /character/switch

Make another character active

## Request

```bash
curl --request POST \
  --url https://api.goldrushbattles.com/character/switch \
  --header 'authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...' \
  --header 'content-type: application/json' \
  --header 'x-api-key: NNFkm341ktSXAoV89eYw6bl4mpU3oMvL' \
  --data '{
	"id": 15
  }'
```

## Response

```
{
  "success": true
}
```


