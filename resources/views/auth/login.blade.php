@extends('layouts.app')

@section('content')
<div class="container col-md-4 mx-auto">
    <h3>Login</h3>
    <form action="/login" method="POST">
        @csrf
        <input type="email" name="email" placeholder="Email" class="form-control mb-2" required>
        <input type="password" name="password" placeholder="Password" class="form-control mb-2" required>
        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
    <a href="/register">Don't have an account? Register</a>
</div>
@endsection
