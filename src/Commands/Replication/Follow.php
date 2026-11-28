<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Replication;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;

class Follow extends Command
{
    protected string $command = 'FOLLOW';

    protected int $argumentCountRequired = 1;
}
