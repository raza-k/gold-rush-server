<?php

namespace GoldRush\Controllers;

use Exception;
use Interop\Container\ContainerInterface;
use Psr\Http\Message\ServerRequestInterface;
use Respect\Validation\Validator as v;


abstract class BaseAdminController {

    /**
     * @var ContainerInterface $ci
     */
    protected $ci = null;

    /**
     * BaseController constructor.
     * @param ContainerInterface $ci
     */
    public function __construct($ci)
    {
        $this->ci = $ci;
    }

    /**
     * Parse csv data into an array
     */
    protected function parseCsvFile($data) {
        $step1 = array_map(
            function ($item) {
                return array_map('trim', str_getcsv($item));
            },
            preg_split("/[\r]*\n/", $data, -1, PREG_SPLIT_NO_EMPTY)
        );

        if(empty($step1) || count($step1) < 2) {
            return null;
        }

        $header = array_shift($step1);
        $step2 = array_map(
            function($item) use ($header) {
                return array_combine($header, $item);
            },
            $step1
        );

        return $step2;
    }

}
