<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Interfaces;

interface CommandObject
{
    /**
     * @return array<int, string>
     */
    public function toArguments(): array;
}
