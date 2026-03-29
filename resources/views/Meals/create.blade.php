@extends('layouts.main')

@section('contant')
    <form action="{{ route('meals.store') }}" method="post" enctype="multipart/form-data">
        @csrf

        <label for="name" class="form-label">Name</label>
        <input type="text" name="name" class="form-control ">
        
        <label for="description" class="form-label">Description</label>
        <input type="text" name="description" class="form-control ">
        
        <label for="price" class="form-label">price</label>
        <input type="text" name="price" class="form-control ">

        <label for="id" class="form-label">Categry</label>
        <select name="category_id" class="form-control">
            @foreach ($categry as $data )
                <option value="{{ $data['id'] }}">{{ $data['name'] }}</option>
            @endforeach
        </select>

        <label for="image" class="form-label mt-2 ">Image</label>
        <input type="file" name="image" class="form-control ">

        <button class="btn btn-primary form-control my-3">Add a New Meal</button> 

    </form>
@endsection