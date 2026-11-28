<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Scripting;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;

class EvalScript extends Command
{
    protected string $command = 'EVAL';

    protected int $argumentCountRequired = 2;
}
