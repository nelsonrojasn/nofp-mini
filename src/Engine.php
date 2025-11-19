<?php

namespace NoFP;

class Engine
{
    public function run(object $action): mixed
    {
        $handlerClass = get_class($action).'Handler';

        if (!class_exists($handlerClass)) {
            throw new \RuntimeException("Handler not found for " . get_class($action));
        }

        $handler = new $handlerClass();

        return $handler($action);
    }
}
