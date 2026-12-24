
@extends('admin.layouts.app')

@section('page-title', 'Dashboard Admin | Walkot Farm')

@section('header-title')
    Selamat datang, {{ auth()->user()->name ?? 'Admin Panen' }}
@endsection

@section('content')

    {{-- =====================================
         KONTEN DASHBOARD
         Letakkan komponen dashboard di sini
    ====================================== --}}

    <div class="dashboard-content">

        {{-- Konten utama dashboard --}}

    </div>

@endsection
