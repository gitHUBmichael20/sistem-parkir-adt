@extends('layouts.app')

@section('title', 'DETAIL TIKET — ' . $ticket->code)
@section('back', true)

@section('content')
    <p class="section-label">● DETAIL TIKET</p>
    <h1 class="page-title">{{ $ticket->code }}</h1>

    @if(session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif

    {{-- Status badge --}}
    <div style="margin-bottom: 28px;">
        @if($ticket->status === 'paid')
            <span style="display:inline-block; background: rgba(0,230,118,0.12); border: 1px solid #00e676; color: #00e676; font-family: 'Share Tech Mono', monospace; font-size: 0.75rem; letter-spacing: 4px; padding: 8px 20px;">
                ● LUNAS
            </span>
        @else
            <span style="display:inline-block; background: rgba(245,197,24,0.1); border: 1px solid #f5c518; color: #f5c518; font-family: 'Share Tech Mono', monospace; font-size: 0.75rem; letter-spacing: 4px; padding: 8px 20px;">
                ● AKTIF
            </span>
        @endif
    </div>

    {{-- Ticket info --}}
    <div class="card" style="margin-bottom: 20px;">
        <div class="card-row">
            <span class="card-row-label">KODE TIKET</span>
            <span class="card-row-value">{{ $ticket->code }}</span>
        </div>
        <div class="card-row">
            <span class="card-row-label">WAKTU MASUK</span>
            <span class="card-row-value">{{ $ticket->entry_time->format('d/m/Y H:i:s') }}</span>
        </div>
        @if($ticket->exit_time)
            <div class="card-row">
                <span class="card-row-label">WAKTU KELUAR</span>
                <span class="card-row-value">{{ $ticket->exit_time->format('d/m/Y H:i:s') }}</span>
            </div>
        @endif
        <div class="card-row">
            <span class="card-row-label">DURASI</span>
            <span class="card-row-value">
                @php
                    $mins = $ticket->duration_minutes ?? (int)$ticket->entry_time->diffInMinutes(now());
                    $h = floor($mins / 60); $m = $mins % 60;
                @endphp
                {{ $h > 0 ? $h . ' JAM ' : '' }}{{ $m }} MENIT
            </span>
        </div>
        <div class="card-row">
            <span class="card-row-label">TOTAL BAYAR</span>
            <span class="card-row-value big">
                Rp {{ number_format($ticket->total_price ?? $ticket->current_price, 0, ',', '.') }}
            </span>
        </div>
        @if($ticket->payment_method)
            <div class="card-row">
                <span class="card-row-label">METODE BAYAR</span>
                <span class="card-row-value" style="color: #00e676;">
                    {{ strtoupper($ticket->payment_method) }}
                </span>
            </div>
        @endif
    </div>

    {{-- Midtrans info (if any) --}}
    @if($ticket->midtrans_order_id)
        <p class="section-heading">● INFO TRANSAKSI MIDTRANS</p>
        <div class="card" style="margin-bottom: 20px;">
            <div class="card-row">
                <span class="card-row-label">ORDER ID</span>
                <span class="card-row-value" style="font-size:0.8rem;">{{ $ticket->midtrans_order_id }}</span>
            </div>
            @if($ticket->midtrans_transaction_id)
                <div class="card-row">
                    <span class="card-row-label">TRANSACTION ID</span>
                    <span class="card-row-value" style="font-size:0.8rem;">{{ $ticket->midtrans_transaction_id }}</span>
                </div>
            @endif
            @if($ticket->payment_status)
                <div class="card-row">
                    <span class="card-row-label">PAYMENT STATUS</span>
                    <span class="card-row-value" style="color: {{ $ticket->payment_status === 'settlement' ? '#00e676' : '#f5c518' }}; font-size:0.78rem; letter-spacing:3px;">
                        {{ strtoupper($ticket->payment_status) }}
                    </span>
                </div>
            @endif
        </div>
    @endif

    {{-- Actions --}}
    @if($ticket->status === 'active')
        <form action="{{ route('admin.checkout') }}" method="POST" style="margin-bottom: 12px;">
            @csrf
            <input type="hidden" name="code" value="{{ $ticket->code }}">
            <button type="submit" class="btn btn-danger btn-block"
                onclick="return confirm('Checkout manual (cash) untuk tiket {{ $ticket->code }}?')">
                💵 CHECKOUT MANUAL (CASH)
            </button>
        </form>
    @endif

    @if($ticket->status === 'active')
        <form action="{{ route('admin.tickets.destroy', $ticket->code) }}" method="POST" style="margin-bottom: 12px;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-ghost btn-block"
                style="border-color: #7f1d1d; color: #c0392b;"
                onclick="return confirm('Hapus tiket ini?\nTidak bisa dibatalkan!')">
                🗑 HAPUS TIKET INI
            </button>
        </form>
    @endif

    <a href="{{ route('admin.tickets') }}" class="btn btn-ghost btn-block" style="margin-top: 8px;">
        ← KEMBALI KE DAFTAR TIKET
    </a>
@endsection
