@extends('layouts.app')

@section('title', 'ADMIN — PARKIR SYSTEM')
@section('back', true)

@push('styles')
<style>
    /* Bigger search input for ticket code */
    .ticket-search-input {
        width: 100%;
        background: #161616;
        border: 2px solid #2a2a2a;
        color: #f5c518;
        font-family: 'Share Tech Mono', monospace;
        font-size: 1.5rem;
        padding: 20px 24px;
        letter-spacing: 5px;
        outline: none;
        transition: border-color 0.2s;
        text-transform: uppercase;
        text-align: center;
    }
    .ticket-search-input:focus {
        border-color: #f5c518;
        box-shadow: 0 0 0 1px rgba(245,197,24,0.2);
    }
    .ticket-search-input::placeholder {
        color: #333;
        font-size: 1rem;
        letter-spacing: 3px;
    }
    .ticket-search-input.is-invalid { border-color: #ff4b1f; color: #e8e8e8; }
</style>
@endpush

@section('content')
    <p class="section-label">● MODE ADMIN</p>
    <h1 class="page-title">PANEL<br>ADMIN</h1>

    {{-- Lookup form --}}
    <form action="{{ route('admin.lookup') }}" method="POST" id="lookupForm">
        @csrf

        <div class="form-group">
            <label class="form-label" for="code">MASUKKAN KODE TIKET</label>
            <input
                type="text"
                class="ticket-search-input {{ $errors->has('code') ? 'is-invalid' : '' }}"
                id="code"
                name="code"
                placeholder="PKR-YYYYMMDD-XXXX"
                value="{{ old('code', isset($ticket) ? $ticket->code : '') }}"
                maxlength="20"
                autocomplete="off"
                autocapitalize="characters"
                required
                autofocus
            >
            @error('code')
                <p class="invalid-feedback">⚠ {{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-block">CEK TIKET</button>
    </form>

    {{-- Result area --}}
    @if(isset($ticket))
        <div style="margin-top: 40px;">

            @if(isset($alreadyPaid) && $alreadyPaid)
                <div class="alert alert-success" style="margin-bottom: 24px;">
                    ✓ TIKET INI SUDAH DIBAYAR
                </div>
                <div class="card">
                    <div class="card-row">
                        <span class="card-row-label">KODE TIKET</span>
                        <span class="card-row-value">{{ $ticket->code }}</span>
                    </div>
                    <div class="card-row">
                        <span class="card-row-label">WAKTU MASUK</span>
                        <span class="card-row-value">{{ $ticket->entry_time->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="card-row">
                        <span class="card-row-label">WAKTU KELUAR</span>
                        <span class="card-row-value">{{ $ticket->exit_time->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="card-row">
                        <span class="card-row-label">DURASI</span>
                        <span class="card-row-value">
                            {{ floor($ticket->duration_minutes / 60) }}j
                            {{ $ticket->duration_minutes % 60 }}m
                        </span>
                    </div>
                    <div class="card-row">
                        <span class="card-row-label">TOTAL BAYAR</span>
                        <span class="card-row-value big">Rp {{ number_format($ticket->total_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="card-row">
                        <span class="card-row-label">STATUS</span>
                        <span class="card-row-value paid-badge">● LUNAS</span>
                    </div>
                </div>

            @else
                <p style="font-family: 'Share Tech Mono', monospace; font-size: 0.68rem; letter-spacing: 3px; color: #555; margin-bottom: 16px;">
                    ● DETAIL KENDARAAN
                </p>
                <div class="card" style="margin-bottom: 16px;">
                    <div class="card-row">
                        <span class="card-row-label">KODE TIKET</span>
                        <span class="card-row-value">{{ $ticket->code }}</span>
                    </div>
                    <div class="card-row">
                        <span class="card-row-label">WAKTU MASUK</span>
                        <span class="card-row-value">{{ $ticket->entry_time->format('d/m/Y H:i:s') }}</span>
                    </div>
                    <div class="card-row">
                        <span class="card-row-label">WAKTU SEKARANG</span>
                        <span class="card-row-value" id="liveTime">--:--:--</span>
                    </div>
                    <div class="card-row">
                        <span class="card-row-label">DURASI (SAAT INI)</span>
                        <span class="card-row-value" id="liveDuration">
                            {{ floor($durationMinutes / 60) }}j {{ $durationMinutes % 60 }}m
                        </span>
                    </div>
                    <div class="card-row">
                        <span class="card-row-label">TOTAL TAGIHAN</span>
                        <span class="card-row-value big" id="livePrice">
                            Rp {{ number_format($price, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="card-row">
                        <span class="card-row-label">STATUS</span>
                        <span class="card-row-value" style="color: #f5c518; font-size: 0.8rem; letter-spacing: 3px;">● AKTIF</span>
                    </div>
                </div>

                <form action="{{ route('admin.checkout') }}" method="POST" id="checkoutForm">
                    @csrf
                    <input type="hidden" name="code" value="{{ $ticket->code }}">
                    <button type="submit" class="btn btn-danger btn-block" id="checkoutBtn"
                        onclick="return confirm('Konfirmasi checkout untuk tiket {{ $ticket->code }}?')">
                        CHECKOUT & BAYAR
                    </button>
                </form>
            @endif
        </div>
    @endif

    {{-- Pricing info --}}
    <div style="margin-top: 48px; border-top: 1px solid #2a2a2a; padding-top: 24px;">
        <p style="font-family: 'Share Tech Mono', monospace; font-size: 0.68rem; letter-spacing: 2px; color: #555; line-height: 1.9;">
            TABEL TARIF:<br>
            &lt;= 1 JAM &nbsp;&nbsp;&nbsp; Rp 2.000<br>
            2 JAM &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Rp 4.000<br>
            3 JAM &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Rp 6.000<br>
            &gt;= 10 JAM &nbsp; Rp 20.000 (MAKS)
        </p>
    </div>
@endsection

@push('scripts')
<script>
    // Auto-uppercase code input
    document.getElementById('code').addEventListener('input', function() {
        const pos = this.selectionStart;
        this.value = this.value.toUpperCase();
        this.setSelectionRange(pos, pos);
    });

    @if(isset($ticket) && !isset($alreadyPaid))
    // Live clock
    function updateLiveTime() {
        const now = new Date();
        document.getElementById('liveTime').textContent =
            now.toLocaleDateString('id-ID') + ' ' + now.toLocaleTimeString('id-ID', { hour12: false });
    }
    updateLiveTime();
    setInterval(updateLiveTime, 1000);
    @endif
</script>
@endpush
