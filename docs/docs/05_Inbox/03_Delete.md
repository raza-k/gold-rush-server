# POST /inbox/v2/delete/\<character id>

Delete a message

## Request

```bash
curl --request POST \
  --url https://api.goldrushbattles.com/inbox/v2/delete/34 \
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

```
{
  "success": true,
  "result": "Message deleted successfully"
}
```

