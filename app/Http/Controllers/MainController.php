<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function test($value): void
    {
        echo "Final string is: " . $this->cleanUpperCaseString($value);
    }
}
