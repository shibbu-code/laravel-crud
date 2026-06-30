<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelloController extends Controller
{
    //
  public  function greet ()

    {
        $students = [
            'shivam',
            'rahul',
            'tmas',
            'sourabh'
        ];
       return view('hello',['students'=>$students]);
    }
}
