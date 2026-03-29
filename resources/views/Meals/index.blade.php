@extends('layouts.main')

@section('contant')
    <h2>Meal</h2>
        <a href="{{ route('meals.create') }}" class="btn btn-primary my-4">Add Meal</a>
        <table class="table ">
            <thead>
                <tr>
                    <th>name</th>
                    <th>Description</th>
                    <th>price</th>
                    <th>image</th>

                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ( $meal as $data)
                <tr>
                    <td>{{ $data['name'] }}</td>
                    <td>{{ $data['description'] }}</td>
                    <td>{{ $data['price'] }}</td>
                    <td><div class="w-25 d-block">
                            <img src="./images/{{ $data['image']  }}" class="w-100" alt="image">
                    </div></td>

                    <td>
                        <a href="{{ route('meals.show' , $data['id']) }}" class="btn btn-info">View</a>
                        <a href="{{ route('meals.edit' , $data['id']) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('meals.destroy' , $data['id']) }}" class="d-inline-block" method="post" >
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