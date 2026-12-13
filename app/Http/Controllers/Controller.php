<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

abstract class Controller
{
    // Mengaktifkan $this->authorize() yang terhubung ke Policy
    use AuthorizesRequests;
}
