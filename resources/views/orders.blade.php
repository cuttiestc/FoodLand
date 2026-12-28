@extends('layout')
@section('content')
<h1>Pesanan & QR</h1>
<form class="card" method="post" action="{{ route('verify') }}">@csrf<label>Kode dari QR pembeli (ketik atau pakai scanner)<input name="code" required></label><button class="btn">Verifikasi pengambilan</button></form>
<div class="grid">@foreach($orders as $o)<div class="card"><h3>{{ $o->code }}</h3>
<p>{{ $o->customer }}: {{ $o->qty }}x {{ $o->menu->name }}<br>{{ ucfirst($o->method) }}, {{ $o->status }}</p>
@if($o->method==='ambil' && $o->status!=='selesai')<div class="qr" data-code="{{ $o->code }}"></div>@endif
@if($o->method==='ambil' && $o->nextStatus())<form method="post" action="{{ route('advance',$o) }}">@csrf @method('patch')<button class="btn">Proses pesanan</button></form>@endif
@if($o->method==='antar')<a href="{{ route('delivery') }}">Atur pengantaran</a>@endif</div>@endforeach</div>
@endsection
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>document.querySelectorAll('.qr').forEach(e=>new QRCode(e,{text:e.dataset.code,width:110,height:110}))</script>
@endpush