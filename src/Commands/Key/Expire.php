<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Key;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;

class Expire extends Command
{
    protected string $command = 'EXPIRE';

    protected int $argumentCountRequired = 3;
}
