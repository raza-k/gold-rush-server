# GET /shop/catalog/\<character id>

Returns the shop bundles available for sale.

## Request

```bash
curl --request GET \
  --url https://api.goldrushbattles.com/shop/catalog/210 \
  --header 'authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.' \
  --header 'x-api-key: NNFkm341ktSXAoV89eYw6bl4mpU3oMvL'
```

## Response

```
{
  "success": true,
  "catalog": [
    {
      "id": 10001,
      "priority": 1100,
      "enabled": 1,
      "title": "Limited Time Offer",
      "label": "Best Value",
      "key": "grb_stater_799",
      "type": "PROMO",
      "cost": 799,
      "limit": 1,
      "image": "images\/shop\/sale_799.png",
      "expires": 93526,
      "startDate": 0,
      "endDate": 0,
      "rewardGold": 20000,
      "rewardGems": 10000
    },
    {
      "id": 20001,
      "priority": 1000,
      "enabled": 1,
      "title": "Explorer Pack",
      "label": "",
      "key": "grb_gems_199",
      "type": "IAP",
      "cost": 199,
      "limit": 0,
      "image": "images\/shop\/jewel_icon.png",
      "expires": 0,
      "startDate": 0,
      "endDate": 0,
      "rewardGold": 4000,
      "rewardGems": 2000
    },
    {
      "id": 20002,
      "priority": 900,
      "enabled": 1,
      "title": "Adventurer Pack",
      "label": "",
      "key": "grb_gems_499",
      "type": "IAP",
      "cost": 499,
      "limit": 0,
      "image": "images\/shop\/jewel_icon.png",
      "expires": 0,
      "startDate": 0,
      "endDate": 0,
      "rewardGold": 10000,
      "rewardGems": 5000
    },
    {
      "id": 20003,
      "priority": 800,
      "enabled": 1,
      "title": "Invader Pack",
      "label": "Most Popular",
      "key": "grb_gems_999",
      "type": "IAP",
      "cost": 999,
      "limit": 0,
      "image": "images\/shop\/jewel_icon.png",
      "expires": 0,
      "startDate": 0,
      "endDate": 0,
      "rewardGold": 20000,
      "rewardGems": 10000
    },
    {
      "id": 20004,
      "priority": 700,
      "enabled": 1,
      "title": "Conqueror Pack",
      "label": "",
      "key": "grb_gems_2999",
      "type": "IAP",
      "cost": 2999,
      "limit": 0,
      "image": "images\/shop\/jewel_icon.png",
      "expires": 0,
      "startDate": 0,
      "endDate": 0,
      "rewardGold": 60000,
      "rewardGems": 30000
    },
    {
      "id": 20005,
      "priority": 600,
      "enabled": 1,
      "title": "Overlord Pack",
      "label": "",
      "key": "grb_gems_9999",
      "type": "IAP",
      "cost": 9999,
      "limit": 0,
      "image": "images\/shop\/jewel_icon.png",
      "expires": 0,
      "startDate": 0,
      "endDate": 0,
      "rewardGold": 200000,
      "rewardGems": 100000
    },
    {
      "id": 30001,
      "priority": 500,
      "enabled": 1,
      "title": "Gold Purse",
      "label": "",
      "key": "",
      "type": "SHOP",
      "cost": 500,
      "limit": 0,
      "image": "images\/shop\/coin_icon.png",
      "expires": 0,
      "startDate": 0,
      "endDate": 0,
      "rewardGold": 1000,
      "rewardGems": 0
    },
    {
      "id": 30002,
      "priority": 400,
      "enabled": 1,
      "title": "Gold Bucket",
      "label": "",
      "key": "",
      "type": "SHOP",
      "cost": 5000,
      "limit": 0,
      "image": "images\/shop\/coin_icon.png",
      "expires": 0,
      "startDate": 0,
      "endDate": 0,
      "rewardGold": 1000,
      "rewardGems": 0
    },
    {
      "id": 30003,
      "priority": 300,
      "enabled": 1,
      "title": "Gold Wagon",
      "label": "",
      "key": "",
      "type": "SHOP",
      "cost": 50000,
      "limit": 0,
      "image": "images\/shop\/coin_icon.png",
      "expires": 0,
      "startDate": 0,
      "endDate": 0,
      "rewardGold": 100000,
      "rewardGems": 0
    },
    {
      "id": 30004,
      "priority": 200,
      "enabled": 1,
      "title": "Gold Mine",
      "label": "",
      "key": "",
      "type": "SHOP",
      "cost": 250000,
      "limit": 0,
      "image": "images\/shop\/coin_icon.png",
      "expires": 0,
      "startDate": 0,
      "endDate": 0,
      "rewardGold": 500000,
      "rewardGems": 0
    },
    {
      "id": 30005,
      "priority": 100,
      "enabled": 1,
      "title": "Gold Mountain",
      "label": "",
      "key": "",
      "type": "SHOP",
      "cost": 500000,
      "limit": 0,
      "image": "images\/shop\/coin_icon.png",
      "expires": 0,
      "startDate": 0,
      "endDate": 0,
      "rewardGold": 1000000,
      "rewardGems": 0
    }
  ]
}
```


