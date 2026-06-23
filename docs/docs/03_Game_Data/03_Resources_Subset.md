# GET /game-data-resources/\<type>

Get game data resources, i.e. images, assets etc for a given type

## Request

```bash
curl --request GET \
  --url https://api.goldrushbattles.com/game-data-resources/skills \
  --header 'x-api-key: NNFkm341ktSXAoV89eYw6bl4mpU3oMvL'
```

## Response

```
{
  "success": true,
  "resources": [
    "images\/skills\/normal.png",
    "images\/skills\/move.png"
  ]
}
```

