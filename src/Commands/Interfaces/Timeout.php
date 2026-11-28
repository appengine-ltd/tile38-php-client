<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Interfaces;

interface Timeout
{
    /**
     * @return static
     */
    public function timeout(float $timeout): static;
}
