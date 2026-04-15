@extends('layouts.app')

@section('title', 'CUSTOMER — PARKIR SYSTEM')
@section('back', true)

@section('content')
    <p class="section-label">● MODE CUSTOMER</p>
    <h1 class="page-title">TIKET<br>BARU</h1>

    <form action="{{ route('customer.create') }}" method="POST" id="ticketForm">
        @csrf
        <button type="submit" class="btn btn-primary btn-block" id="submitBtn">
            🎫 GENERATE & CETAK TIKET
        </button>
    </form>

    <div style="margin-top: 48px; border-top: 1px solid #2a2a2a; padding-top: 24px;">
        <p style="font-family: 'Share Tech Mono', monospace; font-size: 0.68rem; letter-spacing: 2px; color: #555; line-height: 1.9;">
            INFO TARIF:<br>
            JAM PERTAMA &nbsp;&nbsp;&nbsp; Rp 2.000<br>
            JAM BERIKUTNYA &nbsp; Rp 2.000 / JAM<br>
            MAKSIMUM &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Rp 20.000 / HARI
        </p>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('ticketForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        btn.textContent = '⏳ MEMPROSES...';
        btn.disabled = true;
    });
</script>
@endpush
