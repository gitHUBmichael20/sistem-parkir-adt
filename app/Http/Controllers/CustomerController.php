<?php

namespace App\Http\Controllers;

use App\Models\ParkingTicket;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Show the customer landing page with "New Ticket" button.
     */
    public function index()
    {
        return view('customer.index');
    }

    /**
     * Generate a new ticket, save to DB, redirect to print view.
     */
    public function createTicket(Request $request)
    {
        $ticket = ParkingTicket::create([
            'code'       => ParkingTicket::generateCode(),
            'entry_time' => now(),
            'status'     => 'active',
        ]);

        return redirect()->route('customer.ticket', $ticket->code);
    }

    /**
     * Show the printable ticket page (auto-triggers print dialog).
     */
    public function showTicket(string $code)
    {
        $ticket = ParkingTicket::where('code', $code)->firstOrFail();
        return view('customer.ticket', compact('ticket'));
    }
}
