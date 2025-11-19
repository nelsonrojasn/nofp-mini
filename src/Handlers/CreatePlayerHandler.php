<?php

use NoFP\Handler;
use NoFP\Actions\CreatePlayer;
use NoFP\Domain\Player;

class CreatePlayerHandler extends Handler
{
    public function __invoke(CreatePlayer $action): Player
    {
        return new Player($action->name);
    }
}
