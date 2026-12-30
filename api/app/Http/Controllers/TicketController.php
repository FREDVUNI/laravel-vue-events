<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;

class TicketController extends Controller
{
    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'ticket_type' => 'required|string',
                'price' => 'required|numeric',
                'event_id' => 'required|exists:events,id',
                'user_id' => 'required|exists:users,id',
            ]);

            $ticket = Ticket::createTicket($data);
            return response()->json(['tickets' => $ticket], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 400);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }

    public function tickets(Request $request)
    {
        try {
            $tickets = Ticket::where('user_id', $request->user()->id)
                ->whereHas('payment', function ($query) {
                    $query->where('payment_status', 'paid');
                })
                ->with(['event', 'user'])
                ->latest()
                ->get();
            return response()->json(['tickets' => $tickets], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }

    public function show(Request $request, $slug)
    {
        try {
            $ticket = Ticket::where('slug', $slug)->with(['event', 'user', 'payment'])->firstOrFail();

            if ($ticket->user_id !== $request->user()->id) {
                return response()->json(['message' => 'Forbidden.'], 403);
            }

            return response()->json(['ticket' => $ticket], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Ticket not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }

    public function count()
    {
        try {
            $tickets = Ticket::FetchTickets();
            $ticketCount = count($tickets);
            return response()->json(['count' => $ticketCount], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }

}
