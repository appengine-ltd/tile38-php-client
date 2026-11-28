<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Webhook;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;

class Hooks extends Command
{
    protected string $command = 'HOOKS';

    protected int $argumentCountRequired = 1;
}
