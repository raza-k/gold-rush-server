# POST /character/create

Create a new character

## Request

```bash
curl --request POST \
  --url http://api.goldrushbattles.com/character/create \
  --header 'authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...' \
  --header 'content-type: application/json' \
  --header 'x-api-key: NNFkm341ktSXAoV89eYw6bl4mpU3oMvL' \
  --data '{
	"faction": 2
}'
```

## Response

```
{
  "success": true,
  "character": {
    "id": 14,
    "playerId": 14,
    "active": true,
    "gold": "99",
    "factionId": 1,
    "wins": 0,
    "losses": 0,
    "level": 1
  },
  "cards": [
    {
      "id": 79,
      "cardId": 101,
      "tierId": 1,
      "level": 1,
      "xp": 0,
      "wins": 0,
      "losses": 0,
      "health": 101,
      "attack": 101,
      "defense": 101,
      "skills": [
        1011,
        1012,
        1013
      ]
    },
    {
      "id": 80,
      "cardId": 102,
      "tierId": 1,
      "level": 1,
      "xp": 0,
      "wins": 0,
      "losses": 0,
      "health": 101,
      "attack": 11,
      "defense": 91,
      "skills": [
        1021,
        1022,
        1023,
        1024
      ]
    },
    {
      "id": 81,
      "cardId": 103,
      "tierId": 1,
      "level": 1,
      "xp": 0,
      "wins": 0,
      "losses": 0,
      "health": 101,
      "attack": 91,
      "defense": 11,
      "skills": [
        1031,
        1032,
        1033,
        1034
      ]
    },
    {
      "id": 82,
      "cardId": 104,
      "tierId": 1,
      "level": 1,
      "xp": 0,
      "wins": 0,
      "losses": 0,
      "health": 101,
      "attack": 51,
      "defense": 51,
      "skills": [
        1041,
        1042,
        1043,
        1044
      ]
    },
    {
      "id": 83,
      "cardId": 105,
      "tierId": 1,
      "level": 1,
      "xp": 0,
      "wins": 0,
      "losses": 0,
      "health": 101,
      "attack": 41,
      "defense": 41,
      "skills": [
        1051,
        1052,
        1053,
        1054
      ]
    },
    {
      "id": 84,
      "cardId": 106,
      "tierId": 1,
      "level": 1,
      "xp": 0,
      "wins": 0,
      "losses": 0,
      "health": 101,
      "attack": 1,
      "defense": 101,
      "skills": [
        1061,
        1062,
        1063,
        1064
      ]
    }
  ],
  "arenaRecord": {
    "id": 5,
    "seasonId": 201902,
    "arenaId": 10,
    "trophies": 0,
    "wins": 0,
    "losses": 0,
    "ties": 0,
    "streak": 0
  }
}
```


