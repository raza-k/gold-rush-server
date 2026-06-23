# GET /game-data/\<type>

Get game data of a specific type, example `config`

## Request

```bash
curl --request GET \
  --url http://api.goldrushbattles.comgame-data/config \
  --header 'x-api-key: NNFkm341ktSXAoV89eYw6bl4mpU3oMvL'
```

## Response

```
{
  "success": true,
  "data": {
    "config": [
      {
        "id": 1,
        "key": "game.name",
        "value": "GoldRush:Battles"
      },
      {
        "id": 2,
        "key": "starter.gems",
        "value": "298"
      },
      {
        "id": 3,
        "key": "starter.gold",
        "value": "99"
      }
    ]
  }
}
```

