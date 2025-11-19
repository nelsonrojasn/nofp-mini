<?php

namespace NoFP\Actions;

use NoFP\Action;

class MovePlayer extends Action
{
    public function __construct(
        public string $playerId,
        public string $toRoom
    ) {}
}
