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

        $revenuePerMonth = null;
        $topOrganizers = null;
        $signupsPerMonth = null;
        $cumulativeUsersPerMonth = null;
        $topEvents = null;

        if (!$isOrganizer) {
            $paidPayments = (clone $paymentsQuery)
                ->where('payment_status', 'paid')
                ->whereYear('created_at', $currentYear)
                ->get(['created_at', 'commission_amount', 'organizer_amount']);

            $revenuePerMonth = $paidPayments
                ->groupBy(fn ($payment) => $payment->created_at->month)
                ->map(fn ($group) => [
                    'commission' => (int) $group->sum('commission_amount'),
                    'organizer' => (int) $group->sum('organizer_amount'),
                ]);

            $topOrganizers = Payment::where('payment_status', 'paid')
                ->whereHas('ticket.event.organizer')
                ->with('ticket.event.organizer')
                ->get()
                ->groupBy(fn ($payment) => $payment->ticket->event->organizer_id)
                ->map(function ($payments) {
                    $organizer = $payments->first()->ticket->event->organizer;
                    return [
                        'id' => $organizer->id,
                        'name' => $organizer->name,
                        'total_revenue' => (int) $payments->sum('amount'),
                        'commission_generated' => (int) $payments->sum('commission_amount'),
                        'net_payout' => (int) $payments->sum('organizer_amount'),
                    ];
                })
                ->sortByDesc('total_revenue')
                ->take(5)
                ->values();

            $usersThisYear = User::whereYear('created_at', $currentYear)->get(['created_at', 'role']);

            $signupsByMonth = $usersThisYear
                ->groupBy(fn ($u) => $u->created_at->month)
                ->map(fn ($group) => [
                    'admin' => $group->where('role', User::ROLE_ADMIN)->count(),
                    'organizer' => $group->where('role', User::ROLE_ORGANIZER)->count(),
                    'attendee' => $group->where('role', User::ROLE_ATTENDEE)->count(),
                ]);
            $signupsPerMonth = $signupsByMonth;

            $runningTotal = User::whereYear('created_at', '<', $currentYear)->count();
            $cumulativeUsersPerMonth = [];
            for ($month = 1; $month <= 12; $month++) {
                $monthSplit = $signupsByMonth->get($month);
                $runningTotal += $monthSplit ? array_sum($monthSplit) : 0;
                $cumulativeUsersPerMonth[$month] = $runningTotal;
            }

            $topEvents = Ticket::whereHas('payment', function ($query) {
                    $query->where('payment_status', 'paid');
                })
                ->whereHas('event')
                ->with(['event', 'payment'])
                ->get()
                ->groupBy('event_id')
                ->map(function ($tickets) {
                    $event = $tickets->first()->event;
                    return [
                        'id' => $event->id,
                        'title' => $event->title,
                        'tickets_sold' => $tickets->count(),
                        'revenue' => (int) $tickets->sum(fn ($t) => $t->payment->amount ?? 0),
                    ];
                })
                ->sortByDesc('tickets_sold')
                ->take(5)
                ->values();
        }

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
            'revenue_per_month' => $revenuePerMonth,
            'top_organizers' => $topOrganizers,
            'signups_per_month' => $signupsPerMonth,
            'cumulative_users_per_month' => $cumulativeUsersPerMonth,
            'top_events' => $topEvents,
        ], 200);
    }
}
