<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function cleanUpperCaseString($string) : string
    {
        return strtoupper(trim($string));
    }
}
