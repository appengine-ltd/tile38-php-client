<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Key;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;

class Drop extends Command
{
    protected string $command = 'DROP';

    protected int $argumentCountRequired = 1;
}
