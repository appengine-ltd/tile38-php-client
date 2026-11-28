<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Key;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;

class Fexists extends Command
{
    protected string $command = 'FEXISTS';

    protected int $argumentCountRequired = 3;
}
