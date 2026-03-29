@extends('layouts.main')

@section('contant')
    <div class="card">
        <!-- <h1>abdoo</h1> -->
        
            <h4>Name : {{ $categry->name }}</h4>
            <h4>Slug : {{ $categry->slug}}</h4>
       
    </div>
@endsection