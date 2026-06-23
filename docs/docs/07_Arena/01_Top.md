# GET /arena/top/\<year\>/\<season\>/\<arena>

Returns a list of top 10 players for a given arena, season and year. See example request and response below.

## Request

```bash
curl --request GET \
  --url https://api.goldrushbattles.com/arena/top/19/12/7 \
  --header 'authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...' \
  --header 'x-api-key: NNFkm341ktSXAoV89eYw6bl4mpU3oMvL'
```

## Response

```
{
  "success": true,
  "leaderboard": [
    {
      "rank": 1,
      "characterId": 37,
      "factionId": 1,
      "name": "Player-5dca4cdfe4f28",
      "trophies": 153,
      "wins": 6,
      "losses": 5
    },
    {
      "rank": 2,
      "characterId": 39,
      "factionId": 1,
      "name": "Player-5de0afcb7a670",
      "trophies": 100,
      "wins": 6,
      "losses": 5
    },
    {
      "rank": 3,
      "characterId": 34,
      "factionId": 1,
      "name": "Player-5da4156e2be80",
      "trophies": 99,
      "wins": 6,
      "losses": 5
    },
    {
      "rank": 4,
      "characterId": 38,
      "factionId": 2,
      "name": "Player-5dca4cdfe4f28",
      "trophies": 76,
      "wins": 6,
      "losses": 5
    },
    {
      "rank": 5,
      "characterId": 36,
      "factionId": 1,
      "name": "Player-5dc4ee2aac1b4",
      "trophies": 2,
      "wins": 6,
      "losses": 5
    },
    {
      "rank": 6,
      "characterId": 35,
      "factionId": 1,
      "name": "Player-5db7bc30db022",
      "trophies": 0,
      "wins": 6,
      "losses": 5
    }
  ]
}
```


