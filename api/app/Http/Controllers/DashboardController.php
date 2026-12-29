<?php

namespace App\Http\Controllers;

use App\Models\Attendee;
use App\Models\Event;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\User;

class DashboardController
{
    public function getDashboardStats()
    {
        $currentYear = now()->year;

        $ticketsPerMonth = Ticket::whereYear('created_at', $currentYear)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->groupBy('month')
            ->pluck('count', 'month');

        $eventsPerMonth = Event::whereYear('created_at', $currentYear)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->groupBy('month')
            ->pluck('count', 'month');

        return response()->json([
            'total_events' => Event::count(),
            'upcoming_events' => Event::where('start_date', '>=', now())->count(),
            'registered_users' => User::count(),
            'sold_tickets' => Ticket::whereHas('payment', function ($query) {
                $query->where('payment_status', 'paid');
            })->count(),
            'total_attendees' => Attendee::count(),
            'total_revenue' => (int) Payment::where('payment_status', 'paid')->sum('amount'),
            'tickets_per_month' => $ticketsPerMonth,
            'events_per_month' => $eventsPerMonth,
        ], 200);
    }
}
