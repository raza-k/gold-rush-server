<?php

namespace GoldRush\Utils;

class ErrorCodes {

    const EXCEPTION                                = 10001;
    const UNKNOWN                                  = 10002;
    const INVALID_INPUT                            = 10003;
    const GAMEDATA_ISSUE                           = 10004;
    const NOT_ENOUGH_GOLD                          = 10005;
    const NOT_ENOUGH_GEMS                          = 10006;
    const UPGRADE_REQUIRED                         = 10007;
    const SERVER_DOWN                              = 10008;

    const ACL_INVALID_AUTH_HEADER                  = 20001;
    const ACL_LOGIN_REQUIRED                       = 20002;
    const ACL_INVALID_CHARACTER                    = 20003;
    const ACL_PLAYER_NOT_FOUND                     = 20004;
    const ACL_API_KEY                              = 20005;

    const BATTLE_NO_MATCH                          = 30001;
    const BATTLE_CREATE_FAIL                       = 30002;
    const BATTLE_FIND_FAIL                         = 30003;
    const BATTlE_COMMENCE_FAIL                     = 30004;
    const BATTlE_SUMMARY_FAIL                      = 30005;

    const SHOP_CATALOG_FAIL                        = 40001;
    const SHOP_PURCHASE_FAIL                       = 40002;

    const INBOX_FETCH_FAIL                         = 50001;
    const INBOX_DELETE_FAIL                        = 50002;
    const INBOX_COLLECT_FAIL                       = 50003;
    const INBOX_CLAIM_FAIL                         = 50004;

    const PLAYER_CREATE_FAIL                       = 60001;
    const PLAYER_EMAIL_NOT_SET                     = 60002;

    const ARENA_ERROR                              = 70001;
    const ARENA_SEASON_OVER                        = 70002;
}
