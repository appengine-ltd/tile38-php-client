<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Server;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;

class Healthz extends Command
{
    protected string $command = 'HEALTHZ';

    protected int $argumentCountRequired = 0;
}
