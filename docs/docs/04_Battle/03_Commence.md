# POST /battle/commence/\<character id>

Use a skill in battle.

## Request

```bash
curl --request POST \
  --url https://api.goldrushbattles.com/battle/commence/4 \
  --header 'authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...' \
  --header 'content-type: application/json' \
  --header 'x-api-key: NNFkm341ktSXAoV89eYw6bl4mpU3oMvL' \
  --data '{
	"battle": 31,
	"source": 20,
	"target": 24,
	"skill": 1024
}'
```

## Response

```json
{
  "success": true,
  "result": {
    "skillResults": [
      {
        "card": 933,
        "outcome": "win",
        "slot": null,
        "health": 0,
        "defense": -6,
        "attack": 0,
        "xp": 20,
        "effects": [
          {
            "effect": "invisible",
            "color": "0xFFFFFF",
            "duration": null
          }
        ]
      },
      {
        "card": 928,
        "outcome": "loss",
        "slot": null,
        "health": -48,
        "defense": -13,
        "attack": 0,
        "xp": 0,
        "effects": []
      }
    ],
    "counterResults": [
      {
        "card": 928,
        "outcome": "tie",
        "slot": null,
        "health": 0,
        "defense": 0,
        "attack": 0,
        "xp": 2,
        "effects": []
      },
      {
        "card": 933,
        "outcome": "tie",
        "slot": null,
        "health": 0,
        "defense": 0,
        "attack": 0,
        "xp": 0,
        "effects": []
      }
    ],
    "battle": {
      "id": 139,
      "attackerId": 37,
      "defenderId": 22,
      "status": 1,
      "result": 0,
      "endsAt": 1574029833,
      "rewardGold": 0,
      "rewardTrophies": 0,
      "endsIn": 441
    },
    "formation": {
      "attackers": [
        {
          "id": 931,
          "characterId": 37,
          "slot": 5,
          "cardId": 101,
          "factionId": 1,
          "playerCardId": 217,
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
          "id": 932,
          "characterId": 37,
          "slot": 2,
          "cardId": 102,
          "factionId": 1,
          "playerCardId": 218,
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
            1023
          ]
        },
        {
          "id": 933,
          "characterId": 37,
          "slot": 3,
          "cardId": 103,
          "factionId": 1,
          "playerCardId": 219,
          "tierId": 5,
          "level": 1,
          "xp": 60,
          "wins": 0,
          "losses": 0,
          "health": 140,
          "healthMax": 140,
          "attack": 130,
          "defense": 42,
          "timeout": 1574029412,
          "effects": null,
          "skills": [
            1031,
            1032,
            1033
          ]
        },
        {
          "id": 934,
          "characterId": 37,
          "slot": 4,
          "cardId": 104,
          "factionId": 1,
          "playerCardId": 220,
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
            1043
          ]
        },
        {
          "id": 935,
          "characterId": 37,
          "slot": 6,
          "cardId": 105,
          "factionId": 1,
          "playerCardId": 221,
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
            1053
          ]
        },
        {
          "id": 936,
          "characterId": 37,
          "slot": 1,
          "cardId": 106,
          "factionId": 1,
          "playerCardId": 222,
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
            1063
          ]
        }
      ],
      "defenders": [
        {
          "id": 925,
          "characterId": 22,
          "slot": 5,
          "cardId": 301,
          "factionId": 3,
          "playerCardId": 127,
          "tierId": 1,
          "level": 2,
          "xp": 0,
          "wins": 0,
          "losses": 0,
          "health": 101,
          "healthMax": 101,
          "attack": 101,
          "defense": 101,
          "timeout": 0,
          "effects": null,
          "skills": [
            3011,
            3012,
            3013
          ]
        },
        {
          "id": 926,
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
            3023
          ]
        },
        {
          "id": 927,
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
            3033
          ]
        },
        {
          "id": 928,
          "characterId": 22,
          "slot": 4,
          "cardId": 304,
          "factionId": 3,
          "playerCardId": 130,
          "tierId": 1,
          "level": 2,
          "xp": 6,
          "wins": 0,
          "losses": 0,
          "health": 0,
          "healthMax": 101,
          "attack": 61,
          "defense": 22,
          "timeout": 1574029392,
          "effects": null,
          "skills": [
            3041,
            3042,
            3043
          ]
        },
        {
          "id": 929,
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
            3053
          ]
        },
        {
          "id": 930,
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
            3063
          ]
        }
      ]
    }
  }
}
```

