<?php

namespace GoldRush\Utils;

use Respect\Validation\Validator as v;

/**
 * Request data validator
 * @author naveed
 *
 */
class RequestValidator {
    
    /**
     * @param array $data
     * @param array $ruleset
     * @return mixed
     */
    public static function validate(&$data, $ruleset){
        
        $errors = [];
        foreach($ruleset as $field=>$rules){
            foreach(explode('|', $rules) as $rule)
            {
                $value = isset($data[$field]) ? $data[$field] : null;

                $condition = null;
                if(strpos($rule, ':') !== false) {
                    list($rule, $condition) = explode(':', $rule);
                }

                switch($rule){
                    case 'required':
                        if(!isset($data[$field])){
                            $errors[] = "{$field} is required.";
                        }
                        break;

                    case 'file':
                        if(!v::uploaded()->validate($value)) {
                            $errors[] = "{$field} file upload failed:" . $value->getError();
                        }
                        elseif(!v::size('100B')) {
                            $errors[] = "{$field} uploaded file is empty";
                        }
                        break;

                    case 'numeric':
                        if(!v::numeric()->validate($value)){
                            $errors[] = "{$field} must be a number.";
                        }
                        break;
                        
                    case 'email':
                        if($value && !v::email()->validate($value)){
                            $errors[] = "{$field} is not a valid email address.";
                        }
                        break;

                    case 'json':
                        if(!v::json()->validate($value)){
                            $errors[] = "{$field} is not valid json.";
                        }
                        break;
                        
                    case 'optional':
                        $data[$field] = $value;
                        break;

                    case 'trim':
                        $data[$field] = trim($data[$field]);
                        break;

                    case 'min':
                        if(v::numeric()->validate($value)) {
                            if(!v::intVal()->min($condition)->validate($value)) {
                                $errors[] = "{$field} must be greater than or equal to {$condition}";
                            }
                        }
                        else {
                            if (!v::stringType()->length($condition, null)->validate($value)) {
                                $errors[] = "Minimum required length for {$field} is {$condition}.";
                            }
                        }
                        break;

                    case 'max':
                        if(v::numeric()->validate($value)) {
                            if(!v::intVal()->max($condition)->validate($value)) {
                                $errors[] = "{$field} must be less than or equal to {$condition}";
                            }
                        }
                        else {
                            if (!v::stringType()->length(null, $condition)->validate($value)) {
                                $errors[] = "Maximum length for {$field} is {$condition}.";
                            }
                        }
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
