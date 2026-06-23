# GET /player/details

Returns player information.

## Request

```bash
curl --request GET \
  --url https://api.goldrushbattles.com/player/details \
  --header 'authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...' \
  --header 'x-api-key: NNFkm341ktSXAoV89eYw6bl4mpU3oMvL'
```

## Response

```
{
  "success": true,
  "player": {
    "id": 265,
    "email": null,
    "name": "Player-5d8a4df727120",
    "gems": 1500,
    "spend": 4493,
    "cc": 2
  }
}
```

# GET /player/details/complete
Return all player data including character and card information

## Request

```bash
curl --request GET \
  --url https://api.goldrushbattles.com/player/details/complete \
  --header 'authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...' \
  --header 'x-api-key: NNFkm341ktSXAoV89eYw6bl4mpU3oMvL'
```

## Response

```
{
  "success": true,
  "player": {
    "id": 265,
    "email": null,
    "name": "Player-5d8a4df727120",
    "gems": 1500,
    "spend": 4493,
    "cc": 2
  },
  "characters": [
    {
      "character": {
        "id": 244,
        "playerId": 265,
        "active": 1,
        "gold": 6683,
        "factionId": 1,
        "wins": 0,
        "losses": 0,
        "tier": 0,
        "level": 1
      },
      "cards": [
        {
          "id": 1351,
          "cardId": 101,
          "tierId": 2,
          "level": 6,
          "xp": 280,
          "wins": 0,
          "losses": 0,
          "health": 115,
          "attack": 115,
          "defense": 115,
          "skills": [
            1011,
            1012,
            1013
          ]
        },
        {
          "id": 1352,
          "cardId": 102,
          "tierId": 1,
          "level": 2,
          "xp": 15,
          "wins": 0,
          "losses": 0,
          "health": 101,
          "attack": 21,
          "defense": 91,
          "skills": [
            1021,
            1022,
            1023,
            1024
          ]
        },
        {
          "id": 1353,
          "cardId": 103,
          "tierId": 2,
          "level": 3,
          "xp": 190,
          "wins": 0,
          "losses": 0,
          "health": 112,
          "attack": 102,
          "defense": 32,
          "skills": [
            1031,
            1032,
            1033,
            1034
          ]
        },
        {
          "id": 1354,
          "cardId": 104,
          "tierId": 2,
          "level": 8,
          "xp": 330,
          "wins": 0,
          "losses": 0,
          "health": 117,
          "attack": 77,
          "defense": 77,
          "skills": [
            1041,
            1042,
            1043,
            1044
          ]
        },
        {
          "id": 1355,
          "cardId": 105,
          "tierId": 2,
          "level": 6,
          "xp": 280,
          "wins": 0,
          "losses": 0,
          "health": 115,
          "attack": 65,
          "defense": 65,
          "skills": [
            1051,
            1052,
            1053,
            1054
          ]
        },
        {
          "id": 1356,
          "cardId": 106,
          "tierId": 1,
          "level": 1,
          "xp": 10,
          "wins": 0,
          "losses": 0,
          "health": 100,
          "attack": 11,
          "defense": 100,
          "skills": [
            1061,
            1062,
            1063,
            1064
          ]
        }
      ],
      "arenaRecord": {
        "id": 224,
        "seasonId": 10,
        "arenaId": 1,
        "position": 0,
        "trophies": 19,
        "wins": 5,
        "losses": 2,
        "ties": 0,
        "streak": 1
      }
    },
    {
      "character": {
        "id": 248,
        "playerId": 265,
        "active": 0,
        "gold": 39534,
        "factionId": 2,
        "wins": 0,
        "losses": 0,
        "tier": 0,
        "level": 1
      },
      "cards": [
        {
          "id": 1375,
          "cardId": 201,
          "tierId": 1,
          "level": 10,
          "xp": 96,
          "wins": 0,
          "losses": 0,
          "health": 109,
          "attack": 109,
          "defense": 109,
          "skills": [
            2011,
            2012,
            2013
          ]
        },
        {
          "id": 1376,
          "cardId": 202,
          "tierId": 2,
          "level": 1,
          "xp": 126,
          "wins": 0,
          "losses": 0,
          "health": 110,
          "attack": 30,
          "defense": 100,
          "skills": [
            2021,
            2022,
            2023,
            2024
          ]
        },
        {
          "id": 1377,
          "cardId": 203,
          "tierId": 3,
          "level": 2,
          "xp": 541,
          "wins": 0,
          "losses": 0,
          "health": 121,
          "attack": 111,
          "defense": 41,
          "skills": [
            2031,
            2032,
            2033,
            2034
          ]
        },
        {
          "id": 1378,
          "cardId": 204,
          "tierId": 4,
          "level": 1,
          "xp": 1546,
          "wins": 0,
          "losses": 0,
          "health": 130,
          "attack": 90,
          "defense": 90,
          "skills": [
            2041,
            2042,
            2043,
            2044
          ]
        },
        {
          "id": 1379,
          "cardId": 205,
          "tierId": 5,
          "level": 1,
          "xp": 6101,
          "wins": 0,
          "losses": 0,
          "health": 140,
          "attack": 90,
          "defense": 90,
          "skills": [
            2051,
            2052,
            2053,
            2054
          ]
        },
        {
          "id": 1380,
          "cardId": 206,
          "tierId": 7,
          "level": 1,
          "xp": 66226,
          "wins": 0,
          "losses": 0,
          "health": 160,
          "attack": 71,
          "defense": 160,
          "skills": [
            2061,
            2062,
            2063,
            2064
          ]
        }
      ],
      "arenaRecord": {
        "id": 228,
        "seasonId": 10,
        "arenaId": 1,
        "position": 0,
        "trophies": 22,
        "wins": 10,
        "losses": 11,
        "ties": 0,
        "streak": 0
      }
    }
  ]
}
```
