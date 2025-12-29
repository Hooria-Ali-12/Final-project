@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Found Item</h2>
    <form action="/found-items/update/{{ $item->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <input type="text" name="name" value="{{ $item->name }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <input type="text" name="category" value="{{ $item->category }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <input type="date" name="found_date" value="{{ $item->found_date }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <input type="text" name="location" value="{{ $item->location }}" class="form-control" required>
            </div>
            <div class="col-12">
                <textarea name="description" class="form-control" required>{{ $item->description }}</textarea>
            </div>
            <div class="col-md-6">
                <input type="file" name="image" class="form-control">
            </div>
            <div class="col-md-6">
                <input type="text" name="contact_no" value="{{ $item->contact_no }}" class="form-control" required>
            </div>

            <div class="col-12 d-flex justify-content-between mt-3">
                <a href="/found-items" class="btn btn-secondary" style="height:38px; width:100px;">Back</a>
                <button type="submit" class="btn btn-primary" style="height:38px; width:100px;">Update</button>
            </div>
        </div>
    </form>
</div>
@endsection
