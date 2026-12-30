<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Payment extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public static function createPayment(array $data)
    {
        $ticket = Ticket::findOrFail($data['ticket_id']);
        $amount = $data['amount'] ?? $ticket->price;
        $rate = Setting::commissionRate();
        $commissionAmount = (int) round($amount * $rate / 100);

        return $ticket->payment()->create([
            'payment_method'     => $data['payment_method'],
            'payment_status'     => $data['payment_status'] ?? 'pending',
            'transaction_id'     => $data['transaction_id'] ?? 'TRX-' . Str::random(10),
            'amount'             => $amount,
            'commission_rate'    => $rate,
            'commission_amount'  => $commissionAmount,
            'organizer_amount'   => $amount - $commissionAmount,
        ]);
    }
}
