# POST /player/update-profile

Changes a players name and email. Note that email is optional

## Request

```bash
curl --request POST \
  --url https://api.goldrushbattles.com/player/update-profile \
  --header 'content-type: application/json' \
  --header 'authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.' \
  --header 'x-api-key: NNFkm341ktSXAoV89eYw6bl4mpU3oMvL' \
  --data '{
	"name": "12345678",
	"email": "asdas@yoyo.com"
}'
```

## Response

```json
{
  "success": true,
  "player": {
    "id": 27,
    "email": "hello@test.com",
    "name": "12345678",
    "gems": 99,
    "spend": 0,
    "cc": 1
  }
}
```


