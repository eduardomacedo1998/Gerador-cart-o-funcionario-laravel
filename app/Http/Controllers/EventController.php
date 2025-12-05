<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EventController extends Controller
{
    // route: GET /events
    public function index()
    {
        // rota para welcome.blade.php
        return view('welcome');
    }

}