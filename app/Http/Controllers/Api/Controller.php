<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\FindsUserResources;
use App\Http\Controllers\Controller as BaseController;
use App\Traits\ApiResponse;

abstract class Controller extends BaseController
{
    use ApiResponse, FindsUserResources;
}
