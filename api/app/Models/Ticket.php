<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $guarded = [];

    public static function FetchTickets()
    {
        // It only fetches the tickets, and it does it in ONE query.
        return self::whereHas('payment', function ($query) {
            $query->where('payment_status', 'paid');
        })
            ->with(['event', 'user'])
            ->latest()
            ->get();
    }

    public static function createTicket(array $data)
    {
        $event = Event::findOrFail($data['event_id']);
        $user_id = auth()->id();

        $ticket = self::create([
            'ticket_type' => $data['ticket_type'],
            'price' => $data['price'],
            'slug' => Str::slug($event->title . ' ' . $data['ticket_type']),
            'user_id' => $user_id,
            'event_id' => $data['event_id']
        ]);
        return $ticket;
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
