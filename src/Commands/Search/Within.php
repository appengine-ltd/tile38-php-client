<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Search;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;
use AppEngine\Tile38PhpClient\Commands\Interfaces\Timeout;
use AppEngine\Tile38PhpClient\Commands\Traits\HasSearchOptions;
use AppEngine\Tile38PhpClient\Commands\Traits\HasTimeout;

class Within extends Command implements Timeout
{
    use HasSearchOptions;
    use HasTimeout;

    protected string $command = 'WITHIN';

    protected int $argumentCountRequired = 2;
}
