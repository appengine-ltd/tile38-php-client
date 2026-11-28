<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Server;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;

class Role extends Command
{
    protected string $command = 'ROLE';

    protected int $argumentCountRequired = 0;
}
