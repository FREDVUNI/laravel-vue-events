<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Attendee;

class PublicStatsController extends Controller
{
    public function index()
    {
        return response()->json([
            'events_count' => Event::count(),
            'attendees_count' => Attendee::count(),
        ]);
    }
}
