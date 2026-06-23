<?php

namespace GoldRush\Models;

use Illuminate\Database\Eloquent\Model;
use JsonSerializable;

class BaseModel extends Model implements JsonSerializable {

    /**
     * Container
     */
    protected static $container = null;

    /**
     * @var string
     */
    protected $table = null;
    
    /**
     * Disable eloquent timestamp handling
     * @var string
     */
    public $timestamps = false;
    
    /**
     * fields for the model - must be defined in derived classes
     * @var array
     */
    public static $fields = [];

    /**
     * Set container 
     */
    public static function setContainer($container){
		self::$container = $container;
    }

    public function getContainer(){
        return self::$container;
    }

    /**
     * @param int $id
     */
    public static function getCacheKey(int $id) {
        throw new \BadMethodCallException(__METHOD__ . " must implement in derived class");
    }

    /**
     * @return int
     */
    public static function getCacheTTL() {
        return 1800;
    }

    /**
     * {@inheritDoc}
     * @see \Illuminate\Database\Eloquent\Model::save()
     */
    public function save(array $options = []){
        
        if(empty($this->id)){
            $this->created_at = time();
        }
        
        $this->updated_at = time();
        
        return parent::save();
    }
    
    /**
     * @param array $data
     */
    public function __construct($data = []){
        parent::__construct();
        $this->loadup($data);
    }

    /**
     * function load() was taken by base class
     * @param array $data
     * @return BaseModel
     */
    public function loadup($data = []){
        foreach(static::$fields as $field=>$info){
            if(isset($data[$field])){
                $this->$field = $data[$field];
            }
            else {
                $this->$field = $info['default'];
            }
        }
        return $this;
    }

    /**
     * Return a json friendly array of a model
     * @param mixed $params
     * @return array
     */
    public function jsonable($params = null){
        
        $ret = [];
        
        // common fields
        foreach(['id', /*'created_at', 'updated_at'*/] as $field){
            if(isset($this->$field)){
               $camel = lcfirst(str_replace('_', '', ucwords($field, '_')));
               $ret[$camel] = $this->$field;
            }
        }
        
        // fields specific to this class
        foreach(static::$fields as $field=>$info){
            if($info['jsonable']){
                $camel = lcfirst(str_replace('_', '', ucwords($field, '_')));
                $ret[$camel] = $this->$field;
            }
        }

        if($params) {
            foreach($params as $key=>$value) {
                $ret[$key] = $value;
            }
        }

        return $ret;
    }

    /**
     * @return array
     */
    public function jsonSerialize()
    {
        return $this->jsonable();
    }


    /**
     * get names of fields + id
     */
    public static function getFieldNames() {
        return array_merge(["id"], array_keys(static::$fields));
    }
}
