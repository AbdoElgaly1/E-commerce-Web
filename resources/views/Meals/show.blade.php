@extends('layouts.main')

@section('contant')
    <div class="card">
        <div class="card-header">
            <h2 class="text-center">{{ $meals->name }}</h2>
        </div>
        <div class="card-body">
            <img src="{{ asset('images/'.$meals->image) }}" alt="image" class="text-center w-50 d-block mx-auto">
            <h4 class="text-start "> Description : {{ $meals->description }}</h4>
            <h4 class="text-start ">price : {{ $meals->price }}</h4>
        </div>
    </div>
@endsection