<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Utility;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;

class Test extends Command
{
    protected string $command = 'TEST';

    protected int $argumentCountRequired = 0;
}
