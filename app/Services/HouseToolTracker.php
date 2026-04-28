<?php

namespace App\Services;

class HouseToolTracker
{
    private static ?int $lastCreatedHouseId = null;

    private static ?int $lastUpdatedHouseId = null;

    public static function setLastCreated(int $houseId): void
    {
        self::$lastCreatedHouseId = $houseId;
    }

    public static function getLastCreated(): ?int
    {
        return self::$lastCreatedHouseId;
    }

    public static function setLastUpdated(int $houseId): void
    {
        self::$lastUpdatedHouseId = $houseId;
    }

    public static function getLastUpdated(): ?int
    {
        return self::$lastUpdatedHouseId;
    }

    public static function clear(): void
    {
        self::$lastCreatedHouseId = null;
        self::$lastUpdatedHouseId = null;
    }
}
