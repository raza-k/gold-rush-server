# GET /battle/find/\<character id>

Find a new battle or return and existing in-progress battle. Pass the current character id on the url.

## Request

```bash
curl --request GET \
  --url https://api.goldrushbattles.com/battle/find/1 \
  --header 'authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...' \
  --header 'x-api-key: NNFkm341ktSXAoV89eYw6bl4mpU3oMvL'
```

## Response

```json
{
  "success": true,
  "battle": {
    "id": 93,
    "attackerId": 31,
    "defenderId": 22,
    "status": 1,
    "result": 0,
    "endsAt": 1570159996,
    "rewardGold": 0,
    "rewardTrophies": 0,
    "attackerName": "Player-5d92b7e2d8dc5",
    "defenderName": "Player-5d3d339103113",
    "endsIn": 600
  },
  "formation": {
    "attackers": [
      {
        "id": 379,
        "characterId": 31,
        "slot": 5,
        "cardId": 101,
        "factionId": 1,
        "playerCardId": 181,
        "tierId": 1,
        "level": 1,
        "xp": 0,
        "wins": 0,
        "losses": 0,
        "health": 100,
        "healthMax": 100,
        "attack": 100,
        "defense": 100,
        "timeout": 0,
        "effects": null,
        "skills": [
          1011,
          1012,
          1013
        ]
      },
      {
        "id": 380,
        "characterId": 31,
        "slot": 2,
        "cardId": 102,
        "factionId": 1,
        "playerCardId": 182,
        "tierId": 1,
        "level": 1,
        "xp": 0,
        "wins": 0,
        "losses": 0,
        "health": 100,
        "healthMax": 100,
        "attack": 20,
        "defense": 90,
        "timeout": 0,
        "effects": null,
        "skills": [
          1021,
          1022,
          1023,
          1024
        ]
      },
      {
        "id": 381,
        "characterId": 31,
        "slot": 3,
        "cardId": 103,
        "factionId": 1,
        "playerCardId": 183,
        "tierId": 1,
        "level": 1,
        "xp": 0,
        "wins": 0,
        "losses": 0,
        "health": 100,
        "healthMax": 100,
        "attack": 90,
        "defense": 20,
        "timeout": 0,
        "effects": null,
        "skills": [
          1031,
          1032,
          1033,
          1034
        ]
      },
      {
        "id": 382,
        "characterId": 31,
        "slot": 4,
        "cardId": 104,
        "factionId": 1,
        "playerCardId": 184,
        "tierId": 1,
        "level": 1,
        "xp": 0,
        "wins": 0,
        "losses": 0,
        "health": 100,
        "healthMax": 100,
        "attack": 60,
        "defense": 60,
        "timeout": 0,
        "effects": null,
        "skills": [
          1041,
          1042,
          1043,
          1044
        ]
      },
      {
        "id": 383,
        "characterId": 31,
        "slot": 6,
        "cardId": 105,
        "factionId": 1,
        "playerCardId": 185,
        "tierId": 1,
        "level": 1,
        "xp": 0,
        "wins": 0,
        "losses": 0,
        "health": 100,
        "healthMax": 100,
        "attack": 50,
        "defense": 50,
        "timeout": 0,
        "effects": null,
        "skills": [
          1051,
          1052,
          1053,
          1054
        ]
      },
      {
        "id": 384,
        "characterId": 31,
        "slot": 1,
        "cardId": 106,
        "factionId": 1,
        "playerCardId": 186,
        "tierId": 1,
        "level": 1,
        "xp": 0,
        "wins": 0,
        "losses": 0,
        "health": 100,
        "healthMax": 100,
        "attack": 11,
        "defense": 100,
        "timeout": 0,
        "effects": null,
        "skills": [
          1061,
          1062,
          1063,
          1064
        ]
      }
    ],
    "defenders": [
      {
        "id": 373,
        "characterId": 22,
        "slot": 5,
        "cardId": 301,
        "factionId": 3,
        "playerCardId": 127,
        "tierId": 1,
        "level": 1,
        "xp": 0,
        "wins": 0,
        "losses": 0,
        "health": 100,
        "healthMax": 100,
        "attack": 100,
        "defense": 100,
        "timeout": 0,
        "effects": null,
        "skills": [
          3011,
          3012,
          3013
        ]
      },
      {
        "id": 374,
        "characterId": 22,
        "slot": 2,
        "cardId": 302,
        "factionId": 3,
        "playerCardId": 128,
        "tierId": 1,
        "level": 1,
        "xp": 0,
        "wins": 0,
        "losses": 0,
        "health": 100,
        "healthMax": 100,
        "attack": 20,
        "defense": 90,
        "timeout": 0,
        "effects": null,
        "skills": [
          3021,
          3022,
          3023,
          3024
        ]
      },
      {
        "id": 375,
        "characterId": 22,
        "slot": 3,
        "cardId": 303,
        "factionId": 3,
        "playerCardId": 129,
        "tierId": 1,
        "level": 1,
        "xp": 0,
        "wins": 0,
        "losses": 0,
        "health": 100,
        "healthMax": 100,
        "attack": 90,
        "defense": 20,
        "timeout": 0,
        "effects": null,
        "skills": [
          3031,
          3032,
          3033,
          3034
        ]
      },
      {
        "id": 376,
        "characterId": 22,
        "slot": 4,
        "cardId": 304,
        "factionId": 3,
        "playerCardId": 130,
        "tierId": 1,
        "level": 1,
        "xp": 0,
        "wins": 0,
        "losses": 0,
        "health": 100,
        "healthMax": 100,
        "attack": 60,
        "defense": 60,
        "timeout": 0,
        "effects": null,
        "skills": [
          3041,
          3042,
          3043,
          3044
        ]
      },
      {
        "id": 377,
        "characterId": 22,
        "slot": 6,
        "cardId": 305,
        "factionId": 3,
        "playerCardId": 131,
        "tierId": 1,
        "level": 1,
        "xp": 0,
        "wins": 0,
        "losses": 0,
        "health": 100,
        "healthMax": 100,
        "attack": 50,
        "defense": 50,
        "timeout": 0,
        "effects": null,
        "skills": [
          3051,
          3052,
          3053,
          3054
        ]
      },
      {
        "id": 378,
        "characterId": 22,
        "slot": 1,
        "cardId": 306,
        "factionId": 3,
        "playerCardId": 132,
        "tierId": 1,
        "level": 1,
        "xp": 0,
        "wins": 0,
        "losses": 0,
        "health": 100,
        "healthMax": 100,
        "attack": 11,
        "defense": 100,
        "timeout": 0,
        "effects": null,
        "skills": [
          3061,
          3062,
          3063,
          3064
        ]
      }
    ]
  },
  "player": {
    "id": 27,
    "email": null,
    "name": "Player-5d92b7e2d8dc5",
    "gems": 99,
    "spend": 0,
    "cc": 1
  },
  "character": {
    "id": 31,
    "playerId": 27,
    "active": 1,
    "gold": 0,
    "factionId": 1,
    "wins": 0,
    "losses": 0,
    "tier": 0,
    "level": 1
  },
  "opponent": {
    "id": 22,
    "playerId": 19,
    "active": 1,
    "gold": 297,
    "factionId": 3,
    "wins": 0,
    "losses": 0,
    "tier": 1,
    "level": 1
  }
}
```

## Error handling
Sometime finding or creating a battle may fail. For example, due to lack of gold. You can expect the following response in that case:

```json
{
  "success": false,
  "error": "Not enough gold! Need 99 more. Use the shop to purchase more.",
  "errorCode": 10005,
  "player": {
    "id": 23,
    "email": null,
    "name": "Player-5d607adee612e",
    "gems": 24099,
    "spend": 1194,
    "cc": 1
  },
  "character": {
    "id": 26,
    "playerId": 23,
    "active": 1,
    "gold": 0,
    "factionId": 1,
    "wins": 0,
    "losses": 0,
    "level": null
  }
}
```
