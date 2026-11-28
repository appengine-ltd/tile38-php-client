<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Key;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;

class Jset extends Command
{
    protected string $command = 'JSET';

    protected int $argumentCountRequired = 4;
}
