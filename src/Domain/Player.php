<?php

namespace NoFP\Domain;

class Player
{
    public function __construct(
        public string $name,
        public int $energy = 10,
        public array $virtues = [],
        public string $location = 'start'
    ) {}

    public function setLocation(string $room): void
    {
        $this->location = $room;
    }
}
