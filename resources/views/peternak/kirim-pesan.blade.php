@extends('layouts.panel')

@section('title', 'Kirim Pesan - KambingKu')
@section('page-title', 'Kirim Pesan')
@section('page-subtitle', 'Hubungi dan konsultasikan kebutuhan peternakan Anda dengan tim KambingKu')

@section('content')
<div class="max-w-3xl mx-auto">
    @include('partials.kirim-pesan-card', [
        'formAction' => route('pesan.store'),
        'defaultNama' => $user->name ?? '',
        'defaultEmail' => $user->email ?? '',
        'defaultTelepon' => $user->no_hp ?? '',
    ])
</div>
@endsection
