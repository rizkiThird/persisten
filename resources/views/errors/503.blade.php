@extends('errors.layout')

@section('title', 'Halaman Tidak Ditemukan')
@section('code', '503')

@section('slime-visual')
    <div class="relative flex justify-center">
        <div class="absolute inset-0 m-auto rounded-full bg-brand-yellow/20 animate-ping h-28 w-28"></div>

        <img src="{{ asset('storage/Pet(tanpa_animasi).svg') }}" class="relative h-128 w-128 object-contain">
    </div>
@endsection

@section('headline', 'Waduh, Slime-nya Kekenyangan!')

@section('message',
    'Sepertinya Slime kami baru saja "memakan" halaman ini. Coba berikan dia waktu untuk istirahat, atau
    kamu bisa kembali ke jalan yang benar.')
