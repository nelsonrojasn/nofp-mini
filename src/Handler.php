<?php

namespace NoFP;

abstract class Handler
{
    abstract public function __invoke(Action $action): mixed;
}
