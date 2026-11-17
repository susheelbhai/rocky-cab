<?php

use App\Providers\AppServiceProvider;
use App\Providers\BladeServiceProvider;
use App\Providers\FortifyServiceProvider;
use App\Providers\HorizonServiceProvider;
use App\Providers\ScrambleServiceProvider;

return [
    AppServiceProvider::class,
    BladeServiceProvider::class,
    FortifyServiceProvider::class,
    HorizonServiceProvider::class,
    ScrambleServiceProvider::class,
];
