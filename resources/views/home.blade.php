@extends('layouts.app')

@section('content')
    <div class="card">
        @auth
            <h1>Welcome, {{ auth()->user()->name }}</h1>
        @else
            <h1>You are not logged in.</h1>
        @endauth
    </div>
@endsection
