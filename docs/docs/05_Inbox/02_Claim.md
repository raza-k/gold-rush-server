# POST /inbox/v2/claim/\<character id>

Marks a given message as read. Use the special id of `-1` to collect the daily reward message.

## Request

```bash
curl --request POST \
  --url http://api.goldrushbattles.com/inbox/v2/claim/34 \
  --header 'authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...' \
  --header 'content-type: application/json' \
  --header 'x-api-key: NNFkm341ktSXAoV89eYw6bl4mpU3oMvL' \
  --data '{
	"msg_id": 56,
	"offset": 0,
	"length": 10
}'
```

## Response

```json
{
  "success": true,
  "result": "Message claimed successfully"
}
```

