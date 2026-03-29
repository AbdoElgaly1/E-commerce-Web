@extends('layouts.main')

@section('contant')
    <form action="{{ route('meals.update' , $meals->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="name" class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="{{ $meals->name }}">
        
        <label for="description" class="form-label">Description</label>
        <input type="text" name="description" class="form-control " value="{{ $meals->description }}">
        
        <label for="price" class="form-label">price</label>
        <input type="text" name="price" class="form-control " value="{{ $meals->price }}">

        <label for="id" class="form-label">Categry-id</label>
        <input type="number" name="category_id" class="form-control" value="{{ $meals->category_id }}">

        <label for="image" class="form-label">Image</label>
        <input type="file" name="image" class="form-control " value="{{ $meals->image }}">

        <button class="btn btn-primary form-control my-3">Update a Meal</button> 

    </form>
@endsection