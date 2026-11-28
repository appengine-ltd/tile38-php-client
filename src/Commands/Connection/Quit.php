<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Connection;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;

class Quit extends Command
{
    protected string $command = 'QUIT';
}
