<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Replication;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;

class Aofshrink extends Command
{
    protected string $command = 'AOFSHRINK';

    protected int $argumentCountRequired = 0;
}
