@extends('layouts.main')

@section('contant')
        <h2>Categry</h2>
        <a href="{{ route('categry.create') }}" class="btn btn-primary my-4">Add Categry</a>
        
        <!-- //create// -->
        @if (session('sucssec'))
            <div class="alert alert-success">
                {{ session('sucssec') }}
            </div>
        @endif
<!-- //update// -->
        @if (session('Update'))
            <div class="alert alert-primary">
                {{ session('Update') }}
            </div>
        @endif
        <!-- //Delete -->
         @if (session('Delete'))
            <div class="alert alert-danger">
                {{ session('Delete') }}
            </div>
        @endif

        <!-- //Table// -->
         
        <table class="table ">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>name</th>
                    <th>slug</th>

                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ( $categry as $data)
                <tr>
                    <td>{{ $data['id'] }}</td>
                    <td>{{ $data['name'] }}</td>
                    <td>{{ $data['slug'] }}</td>

                    <td>
                        <a href="{{ route('categry.show' , $data['id']) }}" class="btn btn-info">View</a>
                        <a href="{{ route('categry.edit' , $data['id']) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('categry.destroy' , $data['id']) }}" class="d-inline-block" method="post" >
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" type="submit">Delete</button>
                        </form>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
@endsection