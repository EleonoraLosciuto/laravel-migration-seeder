<?php

namespace App\Http\Controllers;

use App\Models\Train;
use Illuminate\Http\Request;


class PageController extends Controller
{
    public function index() {
        $trains = Train::all();

        return view('welcome', compact('trains'));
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
