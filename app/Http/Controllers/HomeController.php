<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke()
    {
        $events = Event::with('tickets')
            ->where('date', '>=', now())
            ->orderBy('date')
            ->take(6)
            ->get();

        return view('welcome', compact('events'));
    }
}
