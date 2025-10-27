@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Welcome, {{ Auth::user()->name }} 👋</h1>
    <p>You are logged in successfully ✅</p>

    @if (session('status'))
        <div class="alert alert-success" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <a href="{{ route('tasks.index') }}" class="btn btn-primary">
        Go to Tasks
    </a>
</div>
@endsection
