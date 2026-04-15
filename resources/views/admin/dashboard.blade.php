@extends('layouts.app')

@section('title', 'ADMIN DASHBOARD — PARKIR SYSTEM')

@section('content')
    <p class="section-label">● MODE ADMIN</p>
    <h1 class="page-title">DASHBOARD</h1>

    @if(session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">⚠ {{ session('error') }}</div>
    @endif

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin: 28px 0;">
        <div class="card">
            <div class="card-row">
                <span class="card-row-label">TIKET AKTIF</span>
                <span class="card-row-value big" style="color: #f5c518;">{{ $activeCount }}</span>
            </div>
        </div>
        <div class="card">
            <div class="card-row">
                <span class="card-row-label">PENDAPATAN HARI INI</span>
                <span class="card-row-value big" style="color: #00e676; font-size: 1.3rem;">
                    Rp {{ number_format($todayRevenue, 0, ',', '.') }}
                </span>
            </div>
        </div>
        <div class="card">
            <div class="card-row">
                <span class="card-row-label">LUNAS HARI INI</span>
                <span class="card-row-value big" style="color: #00e676;">{{ $todayPaidCount }}</span>
            </div>
        </div>
        <div class="card">
            <div class="card-row">
                <span class="card-row-label">TOTAL TIKET</span>
                <span class="card-row-value big">{{ $totalTickets }}</span>
            </div>
        </div>
    </div>

    <h2 class="section-heading">● TIKET TERBARU</h2>
    <div class="card">
        @forelse($recentTickets as $t)
            <div class="card-row" style="padding: 14px 0; border-bottom: 1px solid #1e1e1e;">
                <div>
                    <span style="font-family: 'Share Tech Mono', monospace; font-size: 0.88rem;">{{ $t->code }}</span>
                    <br>
                    <span style="font-family: 'Share Tech Mono', monospace; font-size: 0.62rem; color: #555; letter-spacing: 2px;">
                        {{ $t->entry_time->format('d/m/Y H:i') }}
                        @if($t->payment_method) · {{ strtoupper($t->payment_method) }} @endif
                    </span>
                </div>
                <div style="text-align: right;">
                    <span style="color: {{ $t->status === 'paid' ? '#00e676' : '#f5c518' }}; font-family: 'Share Tech Mono', monospace; font-size: 0.72rem; letter-spacing: 2px; display: block;">
                        {{ $t->status === 'paid' ? '● LUNAS' : '● AKTIF' }}
                    </span>
                    @if($t->total_price)
                        <span style="font-family: 'Share Tech Mono', monospace; font-size: 0.72rem; color: #888;">
                            Rp {{ number_format($t->total_price, 0, ',', '.') }}
                        </span>
                    @endif
                </div>
            </div>
        @empty
            <div class="card-row" style="color: #444; font-family: 'Share Tech Mono', monospace; font-size: 0.75rem; letter-spacing: 2px;">
                BELUM ADA TIKET
            </div>
        @endforelse
    </div>

    <div style="margin-top: 32px; display: flex; flex-direction: column; gap: 12px;">
        <a href="{{ route('admin.lookup.get') }}" class="btn btn-primary btn-block">🔍 CEK / CHECKOUT TIKET (CASH)</a>
        <a href="{{ route('admin.tickets') }}" class="btn btn-ghost btn-block">📋 LIHAT SEMUA TIKET →</a>
    </div>
@endsection
