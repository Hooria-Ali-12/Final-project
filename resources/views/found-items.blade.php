@extends('layouts.app')

@section('content')
<h2>Found Items</h2>

<!-- Search Bar -->
<form method="GET" action="/found-items" class="mb-3 d-flex">
    <input type="text" name="search" placeholder="Search Found Items" class="form-control me-2" value="{{ request('search') }}">
    <button class="btn btn-success">Search</button>
</form>

<!-- Found Items Table -->
<div class="card card-shadow p-3 mb-4 bg-white rounded">
    <table class="table table-hover align-middle">
        <thead class="table-primary">
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Date Found</th>
                <th>Location</th>
                <th>Description</th>
                <th>Image</th>
                <th>Contact</th>
                <th>Actions</th> <!-- NEW -->
            </tr>
        </thead>
        <tbody>
            @foreach($foundItems as $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>{{ $item->category }}</td>
                <td>{{ $item->found_date }}</td>
                <td>{{ $item->location }}</td>
                <td>{{ $item->description }}</td>
                <td>
                    @if($item->image)
                        <img src="{{ asset('images/'.$item->image) }}" width="100" height="100" class="rounded">
                    @endif
                </td>
                <td>{{ $item->contact_no }}</td>
               <td style="text-align:center;">
    <a href="/found-items/{{ $item->id }}" class="btn btn-primary mb-1" style="height:34px; width:100px; font-size:13px;">View</a>
        <a href="/found-items/edit/{{ $item->id }}" class="btn btn-outline-primary" style="height:34px; width:100px; font-size:13px;">Edit</a>

        <a href="/found-items/delete/{{ $item->id }}" onclick="return confirm('Are you sure?')" class="btn btn-primary mb-1" style="height:34px; width:100px; font-size:13px;">Delete</a>
</td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Add Found Item Form -->
<h3>Add Found Item</h3>
<div class="card card-shadow p-4 mb-5 bg-white rounded">
    <form action="/found-items" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <input type="text" name="name" placeholder="Name" class="form-control" required>
            </div>
            <div class="col-md-6">
                <input type="text" name="category" placeholder="Category" class="form-control" required>
            </div>
            <div class="col-md-6">
                <input type="date" name="found_date" class="form-control" required> <!-- corrected field name -->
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
                <button type="submit" class="btn btn-primary w-100">Add Found Item</button>
            </div>
        </div>
    </form>
</div>
@endsection
