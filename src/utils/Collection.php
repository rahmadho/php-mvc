<?php 
namespace Rahmadho\Projects\Utils;

class Collection {
    private $items = [];

    function __construct($items = []) {
        $this->items = $items;
    }

    public function add($item) {
        $this->items[] = $item;
        return $this;
    }

    public function get($key) {
        if (isset($this->items[$key])) {
            return $this->items[$key];
        } else {
            return null;
        }
    }

    public function all() {
        return $this->items;
    }

    public function count() {
        return count($this->items);
    }

    public function isEmpty() {
        return empty($this->items);
    }

    public function each($callback) {
        foreach ($this->items as $item) {
            $callback($item);
        }
    }

    public function filter($filterCallback) {
        $filteredItems = [];
        foreach ($this->items as $item) {
            if ($filterCallback($item)) {
                $filteredItems[] = $item;
            }
        }
        $this->items = $filteredItems ?? $this->items;
        return $this;
    }

    public function map($mapCallback) {
        $mappedItems = [];
        foreach ($this->items as $item) {
            $mappedItems[] = $mapCallback($item);
        }
        $this->items = $mappedItems ?? $this->items;
        return $this;
    }

    public function reduce($initialValue, $reduceCallback) {
        $accumulator = $initialValue;
        foreach ($this->items as $item) {
            $accumulator = $reduceCallback($accumulator, $item);
        }
        $this->items = $accumulator;
        return $this;
    }

    public function where($property, $value) {
        $filteredItems = [];
        foreach ($this->items as $item) {
            if (is_object($item)) {
                if (isset($item->$property) && $item->$property === $value) {
                    $filteredItems[] = $item;
                }
            } elseif (is_array($items)) {
                if (isset($item[$property]) && $item[$property] === $value) {
                    $filteredItems[] = $item;
                }
            }
        }
        $this->items = $filteredItems ?? $this->items;
        return $this;
    }    

    public function first() {
        if (count($this->items) == 0) return null;
        if (func_num_args() == 0) return $this->items[0];
    }    
}
