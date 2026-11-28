<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Scripting;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;

class Evalro extends Command
{
    protected string $command = 'EVALRO';

    protected int $argumentCountRequired = 2;
}
