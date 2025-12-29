@extends('layouts.app')

@section('content')
<h2>Lost Items</h2>

<!-- Search Bar -->
<form method="GET" action="/lost-items" class="mb-3 d-flex">
    <input type="text" name="search" placeholder="Search Lost Items" class="form-control me-2" value="{{ request('search') }}">
    <button class="btn btn-success">Search</button>
</form>

<!-- Lost Items Table -->
<div class="card card-shadow p-3 mb-4 bg-white rounded">
    <table class="table table-hover align-middle">
        <thead class="table-primary">
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Date Lost</th>
                <th>Location</th>
                <th>Description</th>
                <th>Image</th>
                <th>Contact</th>
                <th>Actions</th> <!-- NEW -->
            </tr>
        </thead>
        <tbody>
            @foreach($lostItems as $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>{{ $item->category }}</td>
                <td>{{ $item->lost_date }}</td>
                <td>{{ $item->location }}</td>
                <td>{{ $item->description }}</td>
                <td>
                    @if($item->image)
                        <img src="{{ asset('images/'.$item->image) }}" width="100" height="100" class="rounded">
                    @endif
                </td>
                <td>{{ $item->contact_no }}</td>
             
 <td class="text-center align-middle">
    <div class="d-flex flex-column align-items-center">
        <a href="/lost-items/{{ $item->id }}" class="btn btn-primary mb-1" style="height:34px; width:100px; font-size:13px;">View</a>
        <a href="/lost-items/edit/{{ $item->id }}" class="btn btn-outline-primary" style="height:34px; width:100px; font-size:13px;">Edit</a>
        <a href="/lost-items/delete/{{ $item->id }}" onclick="return confirm('Are you sure?')" class="btn btn-primary mb-1" style="height:34px; width:100px; font-size:13px;">Delete</a>

    </div>
</td>



            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Add Lost Item Form -->
<h3>Add Lost Item</h3>
<div class="card card-shadow p-4 mb-5 bg-white rounded">
    <form action="/lost-items" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <input type="text" name="name" placeholder="Name" class="form-control" required>
            </div>
            <div class="col-md-6">
                <input type="text" name="category" placeholder="Category" class="form-control" required>
            </div>
            <div class="col-md-6">
                <input type="date" name="lost_date" class="form-control" required>
            </div>
            <div class="col-md-6">
                <input type="text" name="location" placeholder="Location" class="form-control" required>
            </div>
            <div class="col-12">
                <textarea name="description" placeholder="Description" class="form-control" required></textarea>
            </div>
            <div class="col-md-6">
                <input type="file" name="image" class="form-control">
            </div>
            <div class="col-md-6">
                <input type="text" name="contact_no" placeholder="Contact No" class="form-control" required>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary w-100">Add Lost Item</button>
            </div>
        </div>
    </form>
</div>
@endsection
