<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        echo 'index';
    }

    public function about()
    {
        echo 'about';
    }

    public function showValue($value)
    {
        echo 'Value sent via route: ' . $value;
    }

    public function showValues($value1, $value2)
    {
        echo 'Values sent via route: "' . $value1 . '" and "' . $value2 . '"';
    }

    public function showValues2(Request $request, $value1, $value2)
    {
        echo 'Values sent via route: "' . $value1 . '" and "' . $value2 . '"';
    }

    public function showOptionalValue($value = null) 
    {
        echo 'Optional value: ' . $value;
    }

    public function showOptionalValue2($value1, $value2 = null) 
    {
        echo "Optional value: $value1 & $value2";
    }

    public function showPost($user_id, $post_id) 
    {
        echo "Posts from user ID: $user_id & post ID: $post_id";
    }
}
