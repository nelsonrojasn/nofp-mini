<?php

namespace NoFP\Domain;

class GameWorld
{
    public static array $players = [];
    public static array $rooms = [];

    public static function registerPlayer(Player $player): string
    {
        $id = uniqid('p_', true);
        static::$players[$id] = $player;
        return $id;
    }

    public static function movePlayer(string $playerId, string $toRoom): void
    {
        if (!isset(static::$players[$playerId])) {
            throw new \RuntimeException("Player not found");
        }

        static::$players[$playerId]->setLocation($toRoom);
    }
}
