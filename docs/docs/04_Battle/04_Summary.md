# POST /battle/commence/\<character id>

Returns the summary of battle. Includes battle and formation information. Useful to use after battle has 

## Request

```bash
curl --request POST \
  --url http://api.goldrushbattles.com/battle/summary/24 \
  --header 'authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.' \
  --header 'content-type: application/json' \
  --header 'x-api-key: NNFkm341ktSXAoV89eYw6bl4mpU3oMvL' \
  --data '{
	"battle": 43
}'
```

## Response

```json
{
  "success": true,
  "result": {
    "battle": {
      "id": 89,
      "attackerId": 30,
      "defenderId": 27,
      "status": 3,
      "result": 2,
      "endsAt": 1569869983,
      "rewardGold": -99,
      "rewardTrophies": -2,
      "endsIn": 0
    },
    "formation": {
      "attackers": [
        {
          "id": 331,
          "characterId": 30,
          "slot": 5,
          "cardId": 101,
          "factionId": 1,
          "playerCardId": 175,
          "tierId": 1,
          "level": 1,
          "xp": 0,
          "wins": 0,
          "losses": 0,
          "health": 111,
          "healthMax": 111,
          "attack": 111,
          "defense": 111,
          "timeout": 0,
          "effects": null,
          "skills": [
            1011,
            1012,
            1013
          ]
        },
        {
          "id": 332,
          "characterId": 30,
          "slot": 2,
          "cardId": 102,
          "factionId": 1,
          "playerCardId": 176,
          "tierId": 1,
          "level": 1,
          "xp": 0,
          "wins": 0,
          "losses": 0,
          "health": 111,
          "healthMax": 111,
          "attack": 21,
          "defense": 101,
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
          "id": 333,
          "characterId": 30,
          "slot": 3,
          "cardId": 103,
          "factionId": 1,
          "playerCardId": 177,
          "tierId": 1,
          "level": 1,
          "xp": 0,
          "wins": 0,
          "losses": 0,
          "health": 111,
          "healthMax": 111,
          "attack": 101,
          "defense": 21,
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
          "id": 334,
          "characterId": 30,
          "slot": 4,
          "cardId": 104,
          "factionId": 1,
          "playerCardId": 178,
          "tierId": 1,
          "level": 1,
          "xp": 8,
          "wins": 0,
          "losses": 0,
          "health": 30,
          "healthMax": 111,
          "attack": 61,
          "defense": 0,
          "timeout": 1569870493,
          "effects": null,
          "skills": [
            1041,
            1042,
            1043,
            1044
          ]
        },
        {
          "id": 335,
          "characterId": 30,
          "slot": 6,
          "cardId": 105,
          "factionId": 1,
          "playerCardId": 179,
          "tierId": 1,
          "level": 1,
          "xp": 0,
          "wins": 0,
          "losses": 0,
          "health": 111,
          "healthMax": 111,
          "attack": 51,
          "defense": 51,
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
          "id": 336,
          "characterId": 30,
          "slot": 1,
          "cardId": 106,
          "factionId": 1,
          "playerCardId": 180,
          "tierId": 1,
          "level": 1,
          "xp": 0,
          "wins": 0,
          "losses": 0,
          "health": 111,
          "healthMax": 111,
          "attack": 11,
          "defense": 111,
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
          "id": 325,
          "characterId": 27,
          "slot": 5,
          "cardId": 101,
          "factionId": 1,
          "playerCardId": 157,
          "tierId": 1,
          "level": 1,
          "xp": 0,
          "wins": 0,
          "losses": 0,
          "health": 111,
          "healthMax": 111,
          "attack": 111,
          "defense": 111,
          "timeout": 0,
          "effects": null,
          "skills": [
            1011,
            1012,
            1013
          ]
        },
        {
          "id": 326,
          "characterId": 27,
          "slot": 2,
          "cardId": 102,
          "factionId": 1,
          "playerCardId": 158,
          "tierId": 1,
          "level": 1,
          "xp": 0,
          "wins": 0,
          "losses": 0,
          "health": 111,
          "healthMax": 111,
          "attack": 21,
          "defense": 101,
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
          "id": 327,
          "characterId": 27,
          "slot": 3,
          "cardId": 103,
          "factionId": 1,
          "playerCardId": 159,
          "tierId": 1,
          "level": 1,
          "xp": 0,
          "wins": 0,
          "losses": 0,
          "health": 111,
          "healthMax": 111,
          "attack": 101,
          "defense": 21,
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
          "id": 328,
          "characterId": 27,
          "slot": 4,
          "cardId": 104,
          "factionId": 1,
          "playerCardId": 160,
          "tierId": 1,
          "level": 1,
          "xp": 0,
          "wins": 0,
          "losses": 0,
          "health": 111,
          "healthMax": 111,
          "attack": 61,
          "defense": 61,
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
          "id": 329,
          "characterId": 27,
          "slot": 6,
          "cardId": 105,
          "factionId": 1,
          "playerCardId": 161,
          "tierId": 1,
          "level": 1,
          "xp": 6,
          "wins": 0,
          "losses": 0,
          "health": 0,
          "healthMax": 111,
          "attack": 51,
          "defense": 0,
          "timeout": 1569870493,
          "effects": null,
          "skills": [
            1051,
            1052,
            1053,
            1054
          ]
        },
        {
          "id": 330,
          "characterId": 27,
          "slot": 1,
          "cardId": 106,
          "factionId": 1,
          "playerCardId": 162,
          "tierId": 1,
          "level": 1,
          "xp": 0,
          "wins": 0,
          "losses": 0,
          "health": 111,
          "healthMax": 111,
          "attack": 11,
          "defense": 111,
          "timeout": 0,
          "effects": null,
          "skills": [
            1061,
            1062,
            1063,
            1064
          ]
        }
      ]
    }
  }
}
```

