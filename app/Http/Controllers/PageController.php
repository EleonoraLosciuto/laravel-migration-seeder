<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index() {
        return view('welcome');
    }

    public function about() {
        return view('chisiamo');
    }

    public function partner() {
        return view("compagnie");
    }

    public function contacts() {
        return view("contatti");
    }
}
