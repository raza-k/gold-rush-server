<?php

namespace GoldRush\Controllers;

use Interop\Container\ContainerInterface;
use Psr\Http\Message\ServerRequestInterface;
use Respect\Validation\Validator as v;


abstract class BaseController {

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
     * request validation helper
     * @param array $data
     * @param array $ruleset
     * @return array
     */
    public static function validate(&$data, $ruleset){
        
        $errors = [];
        foreach($ruleset as $field=>$rules){
            $value = isset($data[$field]) ? $data[$field] : null;
            foreach(explode('|', $rules) as $rule)
            {
                switch($rule){
                    case 'required':
                        if(empty($value)){
                            $errors[] = "{$field} is required.";
                        }
                        break;
                        
                    case 'numeric':
                        if(!is_numeric($value)){
                            $errors[] = "{$field} must be a number.";
                        }
                        break;
                        
                    case 'email':
                        if(!empty($value) && !v::email()->validate($value)){
                            $errors[] = "{$field} is not a valid email address.";
                        }
                        break;
                        
                    case 'optional':
                        $data[$field] = $value;
                        break;
                        
                    default:
                        $errors[] = "{$rule} is not a known rule.";
                        break;
                }
            }
        }
        
        if(!empty($errors)){
            return [false, $errors];
        }
        
        return [true, null];
    }
}