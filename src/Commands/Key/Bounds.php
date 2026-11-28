<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Key;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;

class Bounds extends Command
{
    protected string $command = 'BOUNDS';

    protected int $argumentCountRequired = 1;
}
