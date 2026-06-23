<?php

namespace GoldRush\Models;

class PlayerModel extends BaseModel {

    protected $table = 'players';

    public static $fields = [
        'device_id' => ['type' => 'string', 'default' => null, 'jsonable' => false],
        'email' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'email_token' => ['type' => 'string', 'default' => null, 'jsonable' => false],
        'push_token' => ['type' => 'string', 'default' => null, 'jsonable' => false],
        'name' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'gems' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'spend' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'last_login' => ['type' => 'number', 'default' => 0, 'jsonable' => false],
        'last_collected' => ['type' => 'number', 'default' => 0, 'jsonable' => false],
        'cc' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'user_agent' => ['type' => 'string', 'default' => null, 'jsonable' => false],
    ];

    /**
     * @param int $id
     * @return string
     */
    public static function getCacheKey(int $id) {
        return "plyr_{$id}";
    }

    /**
     * @param $amount
     * @return $this
     */
    public function deductGems($amount) {
        $this->gems = max(0, $this->gems - $amount);
        return $this;
    }

    /**
     * @param $amount
     * @return bool
     */
    public function hasEnoughGems($amount) {
        return ($this->gems >= $amount);
    }

    /**
     * @param $amount
     * @return $this
     */
    public function addGems($amount) {
        $this->gems += $amount;
        return $this;
    }

    /**
     * @param string $email
     */
    public function setEmail(string $email)
    {
        if($email != $this->email)
        {
            if(!$email) {
                $this->email = null;
                $this->email_token = null;
            }
            else {

                if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    throw new \InvalidArgumentException("Invalid email:{$email}");
                }

                $email = strtolower($email);
                $this->email = $this->getContainer()->crypt->encrypt($email);
                $this->email_token = $this->getContainer()->email->hash($email);
            }
        }
    }

    /**
     * @return string|null
     */
    public function getEmail() {

        $email = null;

        if($this->email) {
            $email = $this->getContainer()->crypt->decrypt($this->email);
        }

        return $email;
    }

    /**
     * @param array|null $params
     * @return array
     */
    public function jsonable($params = null)
    {
        $ret = parent::jsonable($params);
        $ret['email'] = $this->getEmail();
        $ret['id'] = crc32($this->id) . $this->id;

        return $ret;
    }
}
