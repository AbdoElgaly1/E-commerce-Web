@extends('layouts.main')

@section('contant')
    <form action="{{ route('categry.update' , $categry->id) }}" method="post">
        @csrf
    @method('PUT')
        <label for="name" class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="{{ $categry->name }}">

        <!-- <label for="slug" class="form-label">Slug</label>
        <input type="text" name="slug" class="form-control" value="{{ $categry->slug }}"> -->

        <button type="submit" class="btn btn-primary form-control my-3">Add</button>
    </form>
@endsection