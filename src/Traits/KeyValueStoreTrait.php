<?php

namespace GoldRush\Traits;

trait KeyValueStoreTrait {

    /**
     * @var array $store
     */
    private $store = [];

    /**
     * Clear the store array
     */
    public function flush() {
        $this->store = [];
    }

    /**
     * @return int
     */
    public function count() {
        return count($this->store);
    }

    /**
     * @param string $key
     * @return string
     */
    public function getKey(string $key) {
        $_key = strtolower(trim($key));
        if(!$_key) {
            throw new \InvalidArgumentException("Invalid key:{$key}");
        }

        return $_key;
    }

    /**
     * @param string $key
     * @param mixed|null $default
     * @return mixed|null
     */
    public function getValue(string $key, $default = null)
    {
        $key = $this->getKey($key);
        if(isset($this->store[$key])) {
            return $this->store[$key];
        }

        return $default;
    }

    /**
     * @param string $key
     * @param mixed $value
     * @return $this
     */
    public function setValue(string $key, $value)
    {
        $key = $this->getKey($key);
        $this->store[$key] = $value;
        return $this;
    }
}
