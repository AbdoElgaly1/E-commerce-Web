@extends('layouts.main')

@section('contant')

    <h2>Add categry</h2><hr>
    <form action="{{ route('categry.store') }}" method="post">
        @csrf

        @error('name')
        <div class="alert alert-danger">
            {{ $message }}
        </div>
        @enderror

        <label for="name" class="form-label">Name</label>
        <input type="text" name="name" class="form-control">

        <!-- <label for="slug" class="form-label">Slug</label>
        <input type="text" name="slug" class="form-control"> -->

        <button type="submit" class="btn btn-primary form-control my-3">Add</button>
    </form>
@endsection
