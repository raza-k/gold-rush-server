<?php

namespace GoldRush\Services;

use InvalidArgumentException;

/**
 * EMAIL related stuff
 */
class EmailService extends BaseService
{
    /**
     * @param string $email
     * @return string
     */
    public function hash(string $email) {

        $email = trim(strtolower($email));
        if(empty($email)) {
            throw new InvalidArgumentException("Email is invalid {$email}");
        }

        return hash('sha256', $this->ci->settings['env'] . ":{$email}:" . $this->ci->settings['crypt']['key']);
    }
}
