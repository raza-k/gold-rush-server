<?php

namespace GoldRush\Services;

use Psr\Container\ContainerInterface;

abstract class BaseService {

    /**
     * @var ContainerInterface
     */
    protected $ci = null;

    /**
     * @param ContainerInterface $container
     */
    public function __construct(ContainerInterface $container){
        $this->ci = $container;
    }
}
