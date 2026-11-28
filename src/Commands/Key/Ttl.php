<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Key;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command as AbstractCommand;

class Ttl extends AbstractCommand
{
    protected string $command = 'TTL';
    
    protected int $argumentCountRequired = 2;
}
