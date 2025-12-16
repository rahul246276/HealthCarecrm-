<?php

namespace App\Core;

use Closure;
use ReflectionClass;
use ReflectionParameter;

class Container
{
    private array $bindings = [];
    private array $instances = [];

    public function set(string $id, Closure $resolver): void
    {
        $this->bindings[$id] = $resolver;
    }

    public function get(string $id)
    {
        if (isset($this->instances[$id])) {
            return $this->instances[$id];
        }

        if (isset($this->bindings[$id])) {
            $this->instances[$id] = ($this->bindings[$id])();
            return $this->instances[$id];
        }

        if (class_exists($id)) {
            $this->instances[$id] = $this->resolve($id);
            return $this->instances[$id];
        }

        throw new \InvalidArgumentException("Service {$id} not found in container.");
    }

    private function resolve(string $id)
    {
        $ref = new ReflectionClass($id);
        $constructor = $ref->getConstructor();

        if (!$constructor) {
            return new $id();
        }

        $deps = array_map(function (ReflectionParameter $param) {
            $type = $param->getType();
            if ($type && !$type->isBuiltin()) {
                return $this->get($type->getName());
            }
            if ($param->isDefaultValueAvailable()) {
                return $param->getDefaultValue();
            }
            throw new \RuntimeException("Cannot resolve dependency {$param->getName()}");
        }, $constructor->getParameters());

        return $ref->newInstanceArgs($deps);
    }
}

