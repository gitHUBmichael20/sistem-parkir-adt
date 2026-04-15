<?php

namespace App\Http\Controllers;

use App\Models\ParkingTicket;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $activeCount = ParkingTicket::active()->count();
        $todayRevenue = ParkingTicket::paid()
            ->whereDate('exit_time', today())
            ->sum('total_price');
        $todayPaidCount = ParkingTicket::paid()
            ->whereDate('exit_time', today())
            ->count();
        $totalTickets = ParkingTicket::count();

        $recentTickets = ParkingTicket::latest()->take(8)->get();

        return view('admin.dashboard', compact(
            'activeCount',
            'todayRevenue',
            'todayPaidCount',
            'totalTickets',
            'recentTickets'
        ));
    }

    public function index(Request $request)
    {
        if ($request->filled('code')) {
            return $this->lookup($request);
        }

        return redirect()->route('admin.dashboard');
    }

    public function lookup(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $code = strtoupper(trim($request->code));
        $ticket = ParkingTicket::where('code', $code)->first();

        if (!$ticket) {
            return back()->withErrors(['code' => 'Ticket not found.'])->withInput();
        }

        if ($ticket->status === 'paid') {
            return view('admin.index', ['ticket' => $ticket, 'alreadyPaid' => true]);
        }

        $durationMinutes = (int) $ticket->entry_time->diffInMinutes(now());
        $price = ParkingTicket::calculatePrice($durationMinutes);

        return view('admin.index', compact('ticket', 'durationMinutes', 'price'));
    }

    public function checkout(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $ticket = ParkingTicket::where('code', strtoupper(trim($request->code)))->firstOrFail();

        if ($ticket->status === 'paid') {
            return back()->with('info', 'Ticket already paid.');
        }

        $exitTime = now();
        $durationMinutes = (int) $ticket->entry_time->diffInMinutes($exitTime);
        $price = ParkingTicket::calculatePrice($durationMinutes);

        $ticket->update([
            'exit_time'        => $exitTime,
            'duration_minutes' => $durationMinutes,
            'total_price'      => $price,
            'status'           => 'paid',
            'payment_method'   => 'cash',
            'payment_status'   => 'settlement',
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', "Ticket {$ticket->code} paid successfully. Total: Rp " . number_format($price));
    }

    // New: List all tickets
    public function tickets(Request $request)
    {
        $query = ParkingTicket::query();

        if ($request->filled('search')) {
            $search = strtoupper(trim($request->search));
            $query->where('code', 'like', "%{$search}%");
        }

        $tickets = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.tickets', compact('tickets'));
    }

    // New: Show single ticket detail
    public function showTicket(string $code)
    {
        $ticket = ParkingTicket::where('code', $code)->firstOrFail();
        return view('admin.show', compact('ticket'));
    }

    // New: Force delete ticket (for errors/lost tickets)
    public function destroy(string $code)
    {
        $ticket = ParkingTicket::where('code', $code)->firstOrFail();

        if ($ticket->status === 'paid') {
            return back()->with('error', 'Cannot delete a paid ticket.');
        }

        $ticket->delete();

        return redirect()->route('admin.tickets')
            ->with('success', "Ticket {$code} has been deleted.");
    }
    
}
