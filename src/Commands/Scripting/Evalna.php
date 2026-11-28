<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Scripting;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;

class Evalna extends Command
{
    protected string $command = 'EVALNA';

    protected int $argumentCountRequired = 2;
}
