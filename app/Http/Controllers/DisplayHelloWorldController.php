<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class DisplayHelloWorldController extends Controller
{
    public function index(): View
    {
        return view('helloworld.index');
    }
}
