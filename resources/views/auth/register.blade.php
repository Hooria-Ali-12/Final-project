@extends('layouts.app')

@section('content')
<div class="container col-md-4 mx-auto">
    <h3>Register</h3>
    <form action="/register" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Name" class="form-control mb-2" required>
        <input type="email" name="email" placeholder="Email" class="form-control mb-2" required>
        <input type="password" name="password" placeholder="Password" class="form-control mb-2" required>
        <button type="submit" class="btn btn-success w-100">Register</button>
    </form>
    <a href="/login">Already have an account? Login</a>
</div>
@endsection
