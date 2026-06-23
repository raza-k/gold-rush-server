<?php

namespace GoldRush\Services;

use Psr\Container\ContainerInterface;
use GoldRush\Traits\KeyValueStoreTrait;

class ClientInfoService extends BaseService
{
    use KeyValueStoreTrait;

    /**
     * ClientInfoService constructor.
     * @param ContainerInterface $container
     */
    public function __construct(ContainerInterface $container)
    {
        parent::__construct($container);

        $userAgent = $container->request->getHeader('User-Agent');
        if($userAgent && is_array($userAgent)) {

            // save raw user_agent
            $this->setValue('user_agent', $container->request->getHeader('User-Agent')[0]);

            // save parsed user_agent
            $parseResult = null;
            parse_str($userAgent[0], $parseResult);
            foreach($parseResult as $key=>$value) {
                $this->setValue($key, trim(strtolower($value)));
            }
        }
    }

    /**
     * @return mixed
     */
    public function getVersion() {
        return $this->getValue('version', '0.0.0');
    }

    /*
     * @return string
     */
    public function getIpAddress() {

        foreach(['HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $header) {
            $ip = $this->ci->getHeader($header);
            if($ip) {
                return $ip;
            }
        }

        return '0.0.0.0';
    }

    /**
     * @return mixed|null
     */
    public function getUserAgent() {
        return $this->getValue('user_agent');
    }
}
