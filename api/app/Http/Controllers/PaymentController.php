<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    private function authorizeAccess(Request $request, Payment $payment)
    {
        $user = $request->user();
        $isOwner = $payment->ticket && $payment->ticket->user_id === $user->id;

        if ($user->role === User::ROLE_ADMIN) {
            return true;
        }

        if ($user->role === User::ROLE_ORGANIZER) {
            return $isOwner || ($payment->ticket
                && $payment->ticket->event
                && $payment->ticket->event->organizer_id === $user->id);
        }

        return $isOwner;
    }

    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'payment_method' => 'required|string',
                'payment_status' => 'required|string',
                'ticket_id' => 'required',
            ]);

            $payment = (new Payment())->createPayment($data);

            return response()->json($payment, 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 400);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }

    public function index(Request $request)
    {
        try {
            $user = $request->user();
            $query = Payment::with(['ticket.event', 'ticket.user'])->latest();

            if ($user->role === User::ROLE_ORGANIZER) {
                $query->whereHas('ticket.event', function ($eventQuery) use ($user) {
                    $eventQuery->where('organizer_id', $user->id);
                });
            }

            return response()->json($query->get());
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }

    public function show(Request $request, $slug)
    {
        try {
            $payment = Payment::with('ticket')->whereHas('ticket', function ($query) use ($slug) {
                $query->where('slug', $slug);
            })->firstOrFail();

            if (!$this->authorizeAccess($request, $payment)) {
                return response()->json(['message' => 'Forbidden.'], 403);
            }

            return response()->json($payment);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }

    public function update(Request $request, $slug)
    {
        try {
            $payment = Payment::with('ticket')->whereHas('ticket', function ($query) use ($slug) {
                $query->where('slug', $slug);
            })->firstOrFail();

            if (!$this->authorizeAccess($request, $payment)) {
                return response()->json(['message' => 'Forbidden.'], 403);
            }

            $isStaff = in_array($request->user()->role, [User::ROLE_ADMIN, User::ROLE_ORGANIZER], true);

            $data = $request->validate([
                'payment_method' => 'sometimes|string',
                'payment_status' => 'sometimes|in:pending,paid,canceled,failed',
            ]);

            if (isset($data['payment_status']) && !$isStaff) {
                unset($data['payment_status']);
            }

            $payment->update($data);

            return response()->json($payment);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 400);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }

    public function cancel(Request $request, $slug)
    {
        try {
            $payment = Payment::with('ticket')->whereHas('ticket', function ($query) use ($slug) {
                $query->where('slug', $slug);
            })->firstOrFail();

            if (!$this->authorizeAccess($request, $payment)) {
                return response()->json(['message' => 'Forbidden.'], 403);
            }

            $payment->update(['payment_status' => 'canceled']);

            return response()->json($payment);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }
}
