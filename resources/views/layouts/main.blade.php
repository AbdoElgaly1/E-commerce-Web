<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    
    <link rel="stylesheet" href="{{ asset('bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <main>
        <section class="container-fluid">
            <div class="row">
                <nav class="col-2 bg-nav sidebar  py-5 vh-100 navbar-expand-lg    fixed-top">
                    <h3>E-conommic Admin</h3>
                    <div class=" d-md-block">
                        <ul class="my-3 list-unstyled ">
                            <li class="my-3"><a href="{{ route('dashboard') }}" class="btn  text-primary d-inline">Dashboard</a></li>
                            <li class="my-3"><a href="{{ route('categry.index') }}" class="btn text-primary">Categry</a></li>
                            <li class="my-3"><a href="{{ route('meals.index') }}" class="btn text-primary">Meals</a></li>
                        </ul>
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button class="btn btn-danger" type="submit">Logout</button>
                        </form>
                    </div>
                </nav>
                <div class="ms col-10 py-5">
                    @yield('contant')
                </div>
            </div>
        </section>
    </main>
</body>
</html>