<?php

namespace NoFP\Actions;

use NoFP\Action;

class CreatePlayer extends Action
{
    public function __construct(
        public string $name
    ) {}
}
