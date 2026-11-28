<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands\Search;

use AppEngine\Tile38PhpClient\Commands\Abstracts\Command;
use AppEngine\Tile38PhpClient\Commands\Interfaces\Timeout;
use AppEngine\Tile38PhpClient\Commands\Traits\HasSearchOptions;
use AppEngine\Tile38PhpClient\Commands\Traits\HasTimeout;

class Nearby extends Command implements Timeout
{
    use HasSearchOptions;
    use HasTimeout;

    protected string $command = 'NEARBY';

    protected int $argumentCountRequired = 2;
}
