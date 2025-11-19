<?php

use NoFP\Handler;
use NoFP\Actions\MovePlayer;
use NoFP\Domain\GameWorld;

class MovePlayerHandler extends Handler
{
    public function __invoke(MovePlayer $action): void
    {
        GameWorld::movePlayer($action->playerId, $action->toRoom);
    }
}
