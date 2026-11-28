<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Objects;

use AppEngine\Tile38PhpClient\Commands\Interfaces\CommandObject;

class GeoHash implements CommandObject
{
    private function __construct(private readonly string $hash)
    {
    }

    public static function make(string $hash): self
    {
        return new self($hash);
    }

    /**
     * @return array<int, string>
     */
    public function toArguments(): array
    {
        return [
            'HASH',
            $this->hash,
        ];
    }
}
