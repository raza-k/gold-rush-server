<?php

namespace GoldRush\Tasks;

use Slim\Container;

abstract class BaseTask
{
    protected Container $ci;

    /**
     * Constructor
     *
     * @param Container $container
     * @return void
     */
    public function __construct(Container $container)
    {
        // access container classes
        // eg $container->get('redis');
        $this->ci = $container;
    }
}
