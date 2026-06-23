# POST /shop/purchase/\<character id>

Make a shop purchase. Receipt is optional and only required for IAP purchases. 

## Request

```bash
curl --request POST \
  --url https://api.goldrushbattles.com/shop/purchase/36 \
  --header 'authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...' \
  --header 'content-type: application/json' \
  --header 'x-api-key: NNFkm341ktSXAoV89eYw6bl4mpU3oMvL' \
  --data '{
	"bundleId": 20001,
	"marketplace": "apple",
	"transactionId": "1000000589236152",
	"receipt": "MIIT6gYJKoZIhvcNAQcCoIIT2zCCE9cCAQExCzAJBgUrDgMCGgUAMIIDiwYJKoZIhvcNAQcBoIIDfASCA3gxggN0MAoCAQgCAQEEAhYAAQAwCwIBGQIBAQQDAgED
                    MAoCARQCAQEEAgwAMAsCAQECAQEEAwIBADALAgELAgEBBAMCAQAwCwIBDgIBAQQDAgFqMAsCAQ8CAQEEAwIBADALAgEQAgEBBAMCAQAwCwIBGQIBAQQDAgED
                    MAwCAQMCAQEEBAwCMjIwDAIBCgIBAQQEFgI0KzANAgENAgEBBAUCAwHWUjANAgETAgEBBAUMAzEuMDAOAgEJAgEBBAYCBFAyNTMwGAIBBAIBAgQQgyD7W5c3
                    aw1XVDKCrU45fDAbAgEAAgEBBBMMEVByb2R1Y3Rpb25TYW5kYm94MBwCAQUCAQEEFAufpQE67LIDiuzkNPh6N2aDZ1PTMB4CAQwCAQEEFhYUMjAxOS0xMS0w
                    N1QwNzoyNzo1OFowHgIBEgIBAQQWFhQyMDEzLTA4LTAxVDA3OjAwOjAwWjAtAgECAgEBBCUMI2NvbS5BY2NlbGVyYXRlZFR1cm4uR29sZFJ1c2hCYXR0bGV
                    zMEQCAQcCAQEEPEkrz8hgJsa5wB+uhWt54JINZI2POX4RP/bKU7H2AZX/XdvJoZQemQPres9UGJj41AGcODC32mgRBxxSlzBjAgEGAgEBBFu6UJoe2HRu3uD
                    A9NaE+RWmJrKaWd33Vu54Ek+xSjuhab/Uj47K5hfssShLKJvsoi2W9fpfs3P09IeQ83h7S6SsAco35gmNcFTHYSNKBOZNKoQdwsjlRY7+A46UMIIBUQIBEQI
                    BAQSCAUcxggFDMAsCAgasAgEBBAIWADALAgIGrQIBAQQCDAAwCwICBrACAQEEAhYAMAsCAgayAgEBBAIMADALAgIGswIBAQQCDAAwCwICBrQCAQEEAgwAMAs
                    CAga1AgEBBAIMADALAgIGtgIBAQQCDAAwDAICBqUCAQEEAwIBATAMAgIGqwIBAQQDAgEBMAwCAgauAgEBBAMCAQAwDAICBq8CAQEEAwIBADAMAgIGsQIBAAA
                    T5vysH1PKmPUhrAJQp2Dt7+mf7/wmv1W16sc1FJCFaJzEOQzI6BAtCgl7ZcsaFpaYeQEGgmJjm4HRBzsApdxXPQ33Y72C3ZiB7j7AfP4o7Q0/omOe/6n/So="
}'
```

## Response

```
{
  "success": true,
  "rewardGems": 2000,
  "rewardGold": 4000,
  "player": {
    "id": 23,
    "email": null,
    "name": "Player-5d607adee612e",
    "gems": 24099,
    "spend": 1194
  },
  "character": {
    "id": 26,
    "playerId": 23,
    "active": 1,
    "gold": 47099,
    "factionId": 1,
    "wins": 0,
    "losses": 0,
    "level": null
  }
}
```

# Test Purchases
To make test purchases please use the following request:

```
{
	"bundleId": 20001,
	"receipt": "fake-hR7krMFfuCrmzneXyJAXFhH9DCMrio4W",
	"marketplace": "fake"
}
```
