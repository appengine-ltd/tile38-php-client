<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Webhook;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;

class Pdelhook extends Command
{
    protected string $command = 'PDELHOOK';

    protected int $argumentCountRequired = 1;
}
