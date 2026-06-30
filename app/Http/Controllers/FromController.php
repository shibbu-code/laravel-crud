<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FromController extends Controller
{
    //
    public function show_details($name , $age)
    {
        return "welcome ".$name." age is ".$age;
    }
}
