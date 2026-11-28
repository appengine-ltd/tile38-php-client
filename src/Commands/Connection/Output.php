<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Connection;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;

class Output extends Command
{
    protected string $command = 'OUTPUT';

    protected int $argumentCountRequired = 1;
}
