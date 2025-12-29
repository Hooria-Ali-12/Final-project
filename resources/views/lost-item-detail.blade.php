@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm p-4 mb-5 bg-white rounded">
        <h2 class="mb-3">{{ $item->name }}</h2>

        <div class="row mb-2">
            <div class="col-md-6"><b>Category:</b> {{ $item->category }}</div>
            <div class="col-md-6"><b>Date Lost:</b> {{ $item->lost_date }}</div>
        </div>

        <div class="row mb-2">
            <div class="col-md-6"><b>Location:</b> {{ $item->location }}</div>
            <div class="col-md-6"><b>Contact:</b> {{ $item->contact_no }}</div>
        </div>

        <div class="mb-2">
            <b>Description:</b>
            <p>{{ $item->description }}</p>
        </div>

        @if($item->image)
        <div class="mb-3">
            <b>Image:</b><br>
            <img src="{{ asset('images/'.$item->image) }}" class="img-fluid rounded" style="max-width:300px;">
        </div>
        @endif
       <div class="d-flex justify-content-between mt-3">
            <a href="/lost-items" class="btn btn-secondary" style="height:46px; width:140px;">Back</a>
            <a href="/lost-items/edit/{{ $item->id }}" class="btn btn-primary" style="height:46px; width:140px;">Edit</a>
        </div>
       
    </div>
</div>
@endsection
