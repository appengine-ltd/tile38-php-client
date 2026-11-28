<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Scripting;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;

class Script extends Command
{
    protected string $command = 'SCRIPT';

    protected int $argumentCountRequired = 1;
}
