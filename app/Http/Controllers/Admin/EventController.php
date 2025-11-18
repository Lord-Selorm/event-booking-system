<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $cacheKey = 'events_' . md5(json_encode($request->all()));
        $minutes = 60; // Cache for 1 hour

        return Cache::remember($cacheKey, $minutes, function () use ($request) {
            return Event::with(['tickets', 'organizer'])
                ->searchByTitle($request->input('search'))
                ->filterByDate($request->input('start_date'), $request->input('end_date'))
                ->orderBy('date', 'asc')
                ->paginate($request->input('per_page', 15));
        });
    }

    // ... rest of your EventController methods
}