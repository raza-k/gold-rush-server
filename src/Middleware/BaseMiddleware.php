<?php

namespace GoldRush\Middleware;

/**
 * Base middleware for API
 * @author naveed
 */
abstract class BaseMiddleware {

    protected $ci = null;

    public function __construct($ci)
    {
        $this->ci = $ci;
    }
}
