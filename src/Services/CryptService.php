<?php

namespace GoldRush\Services;

use CrowdStar\Crypt\Crypt;
use Psr\Container\ContainerInterface;

class CryptService extends BaseService
{
    /**
     * @var Crypt|null
     */
    private $crypt = null;

    /**
     * CryptService constructor.
     * @param ContainerInterface $container
     */
    public function __construct(ContainerInterface $container)
    {
        parent::__construct($container);

        $this->crypt = new Crypt(
            $this->ci->settings['crypt']['key']
        );
    }

    /**
     * @param string $data
     * @return string
     */
    public function encrypt(string $data) {
        return $this->crypt->encrypt($data);
    }

    /**
     * @param string $data
     * @return string
     */
    public function decrypt(string $data) {
        return $this->crypt->decrypt($data);
    }

}
