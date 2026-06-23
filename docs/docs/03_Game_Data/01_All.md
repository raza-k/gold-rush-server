# GET /game-data

Get All of game data

## Request

```bash
curl --request GET \
  --url http://api.goldrushbattles.comgame-data \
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
    ],
    "tiers": [
      {
        "id": 1,
        "name": "common",
        "cost": 199,
        "xpMin": 0,
        "xpMax": 100,
        "xpPerWin": 2,
        "levels": 10,
        "skill": null,
        "image": null
      },
      {
        "id": 2,
        "name": "uncommon",
        "cost": 999,
        "xpMin": 101,
        "xpMax": 200,
        "xpPerWin": 2,
        "levels": 10,
        "skill": null,
        "image": null
      },
      {
        "id": 3,
        "name": "rare",
        "cost": 1999,
        "xpMin": 201,
        "xpMax": 300,
        "xpPerWin": 2,
        "levels": 10,
        "skill": null,
        "image": null
      },
      {
        "id": 4,
        "name": "legendary",
        "cost": 2999,
        "xpMin": 301,
        "xpMax": 400,
        "xpPerWin": 2,
        "levels": 10,
        "skill": null,
        "image": null
      },
      {
        "id": 5,
        "name": "hero",
        "cost": 4999,
        "xpMin": 401,
        "xpMax": 500,
        "xpPerWin": 2,
        "levels": 10,
        "skill": null,
        "image": null
      },
      {
        "id": 6,
        "name": "myth",
        "cost": 6999,
        "xpMin": 501,
        "xpMax": 600,
        "xpPerWin": 2,
        "levels": 10,
        "skill": null,
        "image": null
      },
      {
        "id": 7,
        "name": "god",
        "cost": 9999,
        "xpMin": 601,
        "xpMax": 700,
        "xpPerWin": 2,
        "levels": 10,
        "skill": null,
        "image": null
      }
    ],
    "cards": [
      {
        "id": 101,
        "factionId": 1,
        "name": "Queen",
        "type": "boss",
        "attack": 100,
        "defense": 100,
        "health": 100,
        "row": 2,
        "col": 1,
        "image": "images\/fantasy\/queen.jpg"
      },
      {
        "id": 102,
        "factionId": 1,
        "name": "Dwarf",
        "type": "defense",
        "attack": 10,
        "defense": 90,
        "health": 100,
        "row": 2,
        "col": 2,
        "image": ""
      },
      {
        "id": 103,
        "factionId": 1,
        "name": "Elf",
        "type": "attack",
        "attack": 90,
        "defense": 10,
        "health": 100,
        "row": 1,
        "col": 2,
        "image": ""
      },
      {
        "id": 104,
        "factionId": 1,
        "name": "Warrior",
        "type": "medium",
        "attack": 50,
        "defense": 50,
        "health": 100,
        "row": 1,
        "col": 1,
        "image": ""
      },
      {
        "id": 105,
        "factionId": 1,
        "name": "Wizard",
        "type": "aoe",
        "attack": 60,
        "defense": 40,
        "health": 100,
        "row": 1,
        "col": 3,
        "image": ""
      },
      {
        "id": 106,
        "factionId": 1,
        "name": "Wall",
        "type": "blocker",
        "attack": 0,
        "defense": 100,
        "health": 100,
        "row": 3,
        "col": 1,
        "image": ""
      },
      {
        "id": 201,
        "factionId": 2,
        "name": "King",
        "type": "boss",
        "attack": 100,
        "defense": 100,
        "health": 100,
        "row": 2,
        "col": 1,
        "image": "images\/darkness\/king.jpg"
      },
      {
        "id": 202,
        "factionId": 2,
        "name": "Ogre",
        "type": "defense",
        "attack": 10,
        "defense": 90,
        "health": 100,
        "row": 2,
        "col": 2,
        "image": ""
      },
      {
        "id": 203,
        "factionId": 2,
        "name": "Dragon",
        "type": "attack",
        "attack": 90,
        "defense": 10,
        "health": 100,
        "row": 1,
        "col": 2,
        "image": ""
      },
      {
        "id": 204,
        "factionId": 2,
        "name": "Skeleton",
        "type": "medium",
        "attack": 50,
        "defense": 50,
        "health": 100,
        "row": 1,
        "col": 1,
        "image": ""
      },
      {
        "id": 205,
        "factionId": 2,
        "name": "Demon",
        "type": "aoe",
        "attack": 60,
        "defense": 40,
        "health": 100,
        "row": 3,
        "col": 1,
        "image": ""
      },
      {
        "id": 206,
        "factionId": 2,
        "name": "Boulder",
        "type": "blocker",
        "attack": 0,
        "defense": 100,
        "health": 100,
        "row": 3,
        "col": 1,
        "image": ""
      }
    ],
    "factions": [
      {
        "id": 1,
        "name": "light"
      },
      {
        "id": 2,
        "name": "darkness"
      }
    ]
  }
}
```

