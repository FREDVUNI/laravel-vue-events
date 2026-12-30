<?php

namespace App\Http\Controllers;

use App\Models\Attendee;
use App\Models\Event;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController
{
    public function getDashboardStats(Request $request)
    {
        $user = $request->user();
        $isOrganizer = $user->role === User::ROLE_ORGANIZER;
        $currentYear = now()->year;

        $eventsQuery = Event::query();
        $ticketsQuery = Ticket::query();
        $attendeesQuery = Attendee::query();
        $paymentsQuery = Payment::query();

        if ($isOrganizer) {
            $eventsQuery->where('organizer_id', $user->id);
            $ticketsQuery->whereHas('event', function ($query) use ($user) {
                $query->where('organizer_id', $user->id);
            });
            $attendeesQuery->whereHas('event', function ($query) use ($user) {
                $query->where('organizer_id', $user->id);
            });
            $paymentsQuery->whereHas('ticket.event', function ($query) use ($user) {
                $query->where('organizer_id', $user->id);
            });
        }

        $ticketsPerMonth = (clone $ticketsQuery)
            ->whereYear('created_at', $currentYear)
            ->get(['created_at'])
            ->groupBy(fn ($ticket) => $ticket->created_at->month)
            ->map->count();

        $eventsPerMonth = (clone $eventsQuery)
            ->whereYear('created_at', $currentYear)
            ->get(['created_at'])
            ->groupBy(fn ($event) => $event->created_at->month)
            ->map->count();

        return response()->json([
            'scope' => $isOrganizer ? 'mine' : 'all',
            'total_events' => (clone $eventsQuery)->count(),
            'upcoming_events' => (clone $eventsQuery)->where('start_date', '>=', now())->count(),
            'registered_users' => $isOrganizer ? null : User::count(),
            'sold_tickets' => (clone $ticketsQuery)->whereHas('payment', function ($query) {
                $query->where('payment_status', 'paid');
            })->count(),
            'total_attendees' => (clone $attendeesQuery)->count(),
            'total_revenue' => (int) (clone $paymentsQuery)->where('payment_status', 'paid')->sum('amount'),
            'tickets_per_month' => $ticketsPerMonth,
            'events_per_month' => $eventsPerMonth,
        ], 200);
    }
}
