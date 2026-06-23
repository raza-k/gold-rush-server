# Error Reporting
Errors are reported from the API server using a consistent json format. Every response has a `success` field that indicates
either `true` or `false` status of the call. In addition, the `error` and `errorCode` fields of the response can be examine to
figure out what is happening and show a relevant message to the user. 

## Error Example:

```json
{
    "success": false,
    "errorCode": 20003,
    "errorTitle": "Purchase Failed",
    "error": "Could not make a purchase, invalid receipt"
}
```

## Error Codes
Following table lists the list of errors you may expect from the server.

| Description           | Code  |
|-----------------------|-------|
EXCEPTION               |10001  |
UNKNOWN                 |10002  |
INVALID_INPUT           |10003  |
GAMEDATA_ISSUE          |10004  |
NOT_ENOUGH_GOLD         |10005  |
NOT_ENOUGH_GEMS         |10006  |
UPGRADE_REQUIRED        |10007  |
SERVER_DOWN             |10008  |
ACL_INVALID_AUTH_HEADER |20001  |
ACL_LOGIN_REQUIRED      |20002  |
ACL_INVALID_CHARACTER   |20003  |
ACL_PLAYER_NOT_FOUND    |20004  |
ACL_API_KEY             |20005  |
BATTLE_NO_MATCH         |30001  |
BATTLE_CREATE_FAIL      |30002  |
BATTLE_FIND_FAIL        |30003  |
BATTlE_COMMENCE_FAIL    |30004  |
BATTlE_SUMMARY_FAIL     |30005  |
SHOP_CATALOG_FAIL       |40001  |
SHOP_PURCHASE_FAIL      |40002  |
INBOX_FETCH_FAIL        |50001  |
INBOX_DELETE_FAIL       |50002  |
INBOX_COLLECT_FAIL      |50003  |
INBOX_CLAIM_FAIL        |50004  |
PLAYER_CREATE_FAIL      |60001  |
PLAYER_EMAIL_NOT_SET    |60002  |
