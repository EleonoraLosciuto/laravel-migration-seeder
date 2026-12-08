<?php

namespace App\Http\Controllers;

use App\Models\Train;
use Illuminate\Http\Request;


class PageController extends Controller
{
    public function index() {
        $isToday = false;
        $trains = Train::all();

        return view('welcome', compact('trains', 'isToday'));
    }

    public function today() {
        $isToday = true;
        $trains = Train::where('departure_date', '>=', now()->toDateString())
        ->orderBy('departure_date')
        ->orderBy('departure_time')
        ->get();

        return view('welcome', compact('trains', 'isToday'));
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
