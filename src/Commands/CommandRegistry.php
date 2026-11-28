<?php

declare(strict_types=1);

namespace AppEngine\Tile38PhpClient\Commands;

use AppEngine\Tile38PhpClient\Commands\Channel\Chans;
use AppEngine\Tile38PhpClient\Commands\Channel\Delchan;
use AppEngine\Tile38PhpClient\Commands\Channel\Pdelchan;
use AppEngine\Tile38PhpClient\Commands\Channel\Psubscribe;
use AppEngine\Tile38PhpClient\Commands\Channel\Setchan;
use AppEngine\Tile38PhpClient\Commands\Channel\Subscribe;
use AppEngine\Tile38PhpClient\Commands\Connection\Auth;
use AppEngine\Tile38PhpClient\Commands\Connection\Output;
use AppEngine\Tile38PhpClient\Commands\Connection\Ping;
use AppEngine\Tile38PhpClient\Commands\Connection\Quit;
use AppEngine\Tile38PhpClient\Commands\Interfaces\Command;
use AppEngine\Tile38PhpClient\Commands\Key\Bounds;
use AppEngine\Tile38PhpClient\Commands\Key\Del;
use AppEngine\Tile38PhpClient\Commands\Key\Drop;
use AppEngine\Tile38PhpClient\Commands\Key\Exists;
use AppEngine\Tile38PhpClient\Commands\Key\Expire;
use AppEngine\Tile38PhpClient\Commands\Key\Fexists;
use AppEngine\Tile38PhpClient\Commands\Key\Fget;
use AppEngine\Tile38PhpClient\Commands\Key\Fset;
use AppEngine\Tile38PhpClient\Commands\Key\Get;
use AppEngine\Tile38PhpClient\Commands\Key\Jdel;
use AppEngine\Tile38PhpClient\Commands\Key\Jget;
use AppEngine\Tile38PhpClient\Commands\Key\Jset;
use AppEngine\Tile38PhpClient\Commands\Key\Keys;
use AppEngine\Tile38PhpClient\Commands\Key\Pdel;
use AppEngine\Tile38PhpClient\Commands\Key\Persist;
use AppEngine\Tile38PhpClient\Commands\Key\Rename;
use AppEngine\Tile38PhpClient\Commands\Key\Renamenx;
use AppEngine\Tile38PhpClient\Commands\Key\Set;
use AppEngine\Tile38PhpClient\Commands\Key\Stats;
use AppEngine\Tile38PhpClient\Commands\Key\Ttl;
use AppEngine\Tile38PhpClient\Commands\Replication\Aof;
use AppEngine\Tile38PhpClient\Commands\Replication\Aofmd5;
use AppEngine\Tile38PhpClient\Commands\Replication\Aofshrink;
use AppEngine\Tile38PhpClient\Commands\Replication\Follow;
use AppEngine\Tile38PhpClient\Commands\Scripting\Evalna;
use AppEngine\Tile38PhpClient\Commands\Scripting\Evalnasha;
use AppEngine\Tile38PhpClient\Commands\Scripting\Evalro;
use AppEngine\Tile38PhpClient\Commands\Scripting\Evalrosha;
use AppEngine\Tile38PhpClient\Commands\Scripting\EvalScript;
use AppEngine\Tile38PhpClient\Commands\Scripting\Evalsha;
use AppEngine\Tile38PhpClient\Commands\Scripting\Script;
use AppEngine\Tile38PhpClient\Commands\Search\Intersects;
use AppEngine\Tile38PhpClient\Commands\Search\Nearby;
use AppEngine\Tile38PhpClient\Commands\Search\Scan;
use AppEngine\Tile38PhpClient\Commands\Search\Search;
use AppEngine\Tile38PhpClient\Commands\Search\Within;
use AppEngine\Tile38PhpClient\Commands\Server\Config;
use AppEngine\Tile38PhpClient\Commands\Server\Flushdb;
use AppEngine\Tile38PhpClient\Commands\Server\Gc;
use AppEngine\Tile38PhpClient\Commands\Server\Healthz;
use AppEngine\Tile38PhpClient\Commands\Server\Info;
use AppEngine\Tile38PhpClient\Commands\Server\ReadonlyMode;
use AppEngine\Tile38PhpClient\Commands\Server\Role;
use AppEngine\Tile38PhpClient\Commands\Server\Server;
use AppEngine\Tile38PhpClient\Commands\Utility\Raw;
use AppEngine\Tile38PhpClient\Commands\Utility\Test;
use AppEngine\Tile38PhpClient\Commands\Webhook\Delhook;
use AppEngine\Tile38PhpClient\Commands\Webhook\Hooks;
use AppEngine\Tile38PhpClient\Commands\Webhook\Pdelhook;
use AppEngine\Tile38PhpClient\Commands\Webhook\Sethook;

/**
 * Maps each Tile38 wire command to its command class. This is the single
 * source of truth for the commands exposed by the client.
 */
final class CommandRegistry
{
    public const array COMMANDS = [

        'aof' => Aof::class,
        'aofmd5' => Aofmd5::class,
        'aofshrink' => Aofshrink::class,

        'auth' => Auth::class,

        'bounds' => Bounds::class,
        'chans' => Chans::class,

        'config' => Config::class,
        'del' => Del::class,
        'delchan' => Delchan::class,

        'delhook' => Delhook::class,
        'drop' => Drop::class,

        'eval' => EvalScript::class,
        'evalna' => Evalna::class,
        'evalnasha' => Evalnasha::class,
        'evalro' => Evalro::class,
        'evalrosha' => Evalrosha::class,
        'evalsha' => Evalsha::class,
        'exists' => Exists::class,
        'expire' => Expire::class,
        'fexists' => Fexists::class,
        'fget' => Fget::class,
        'flushdb' => Flushdb::class,
        'follow' => Follow::class,
        'fset' => Fset::class,
        'gc' => Gc::class,
        'get' => Get::class,
        'healthz' => Healthz::class,
        'hooks' => Hooks::class,
        'info' => Info::class,

        'intersects' => Intersects::class,
        'jdel' => Jdel::class,
        'jget' => Jget::class,
        'jset' => Jset::class,
        'keys' => Keys::class,
        'nearby' => Nearby::class,
        'output' => Output::class,
        'pdel' => Pdel::class,
        'pdelchan' => Pdelchan::class,
        'pdelhook' => Pdelhook::class,
        'persist' => Persist::class,
        'ping' => Ping::class,
        'psubscribe' => Psubscribe::class,
        'quit' => Quit::class,
        'raw' => Raw::class,
        'readonly' => ReadonlyMode::class,
        'rename' => Rename::class,
        'renamenx' => Renamenx::class,
        'role' => Role::class,
        'scan' => Scan::class,
        'script' => Script::class,
        'search' => Search::class,
        'server' => Server::class,
        'set' => Set::class,
        'setchan' => Setchan::class,
        'sethook' => Sethook::class,
        'stats' => Stats::class,
        'subscribe' => Subscribe::class,

        'test' => Test::class,
        'ttl' => Ttl::class,
        'within' => Within::class,
    ];
}
