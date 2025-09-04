<?php

namespace Aniket\CliUX\Facades;

use Illuminate\Support\Facades\Facade;

class CliUX extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'cliux';
    }
}
