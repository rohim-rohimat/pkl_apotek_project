@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <h4>👋 Halo, {{ Auth::user()->name }}</h4>
            <p>Selamat datang di Dashboard User!</p>
        </div>
    </div>
</div>
@endsection
