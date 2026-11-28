<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Key;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;

class Exists extends Command
{
    protected string $command = 'EXISTS';

    protected int $argumentCountRequired = 2;
}
