<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Objects;

use AppEngine\Tile38PhpClient\Commands\Interfaces\CommandObject;

class Point implements CommandObject
{
    private function __construct(
        private readonly float $latitude,
        private readonly float $longitude,
        private readonly ?float $z = null,
    ) {
    }

    public static function make(float $latitude, float $longitude, ?float $z = null): self
    {
        return new self($latitude, $longitude, $z);
    }

    /**
     * @return array<int, string>
     */
    public function toArguments(): array
    {
        $arguments = [
            'POINT',
            (string) $this->latitude,
            (string) $this->longitude,
        ];

        if ($this->z !== null) {
            $arguments[] = (string) $this->z;
        }

        return $arguments;
    }
}
