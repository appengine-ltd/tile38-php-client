<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Key;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;

class Jdel extends Command
{
    protected string $command = 'JDEL';

    protected int $argumentCountRequired = 3;
}
