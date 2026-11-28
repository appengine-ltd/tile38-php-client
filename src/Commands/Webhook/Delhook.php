<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Webhook;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;

class Delhook extends Command
{
    protected string $command = 'DELHOOK';

    protected int $argumentCountRequired = 1;
}
