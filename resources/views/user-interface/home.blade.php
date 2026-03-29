<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
    <link rel="stylesheet" href="{{ asset('bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body class="bg-dark text-white">
    

    <main>
        <section>
            <div class=" bg text-white text-center py-5">
                <!-- <div class="d-flex justify-content-end">
                    <a href="{{ route('dashboard') }}" class="rounded-c  btn btn-primary">go to dashboard</a>
                </div>     -->
                <h1 >Gourmet Haven</h1>
                <p>savor the fimest culinary creations</p>
            </div>
            <div class="text-center my-3">
                <h1 class="h1 border-bottom border-info border-3 my-3 d-inline-block">Our Menu</h1>
                
                
                @if ($meal)
                    <div class="container ">
                        <div class="row d-flex g-2 justify-content-center ">
                             @foreach ($meal as $meals )
                                 <div class="card    text-white cerd m-3 rounded-3 col-3">
                                    <img src="{{ asset('images/'.$meals->image) }}" class="image w-100 h-50 rounded-3 my-2" alt="image">
                                    <div class="d-flex justify-content-between">
                                        <h4 class="text-start mx-1 ">{{ $meals->name }}</h4>
                                        <h4 class="text-end"><span class="text-info">${{ $meals->price }}</span></h4>
                                    </div>
                                    <p class="text-start mx-1">{{ $meals->description }}</p>
                                    @foreach ($categry as $data )
                                        @if ($meals->category_id == $data->id)
                                            <p class="mx-1 text-start"><span class="bg-info px-1 rounded-2">{{ $data->name }}</span></p>
                                        @endif
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                
            </div>
        </section>
        <section>
            <!-- Footer -->
<footer class="bg text-white text-center text-lg-start mt-5">
  <div class="container p-4">
    <div class="row">

      <!-- About -->
      <div class="col-lg-6 col-md-12 mb-4">
        <h5 class="text-uppercase">My Website</h5>
        <p>
          This is a simple footer created using Bootstrap.
        </p>
      </div>

      <!-- Links -->
      <div class="col-lg-3 col-md-6 mb-4">
        <h5 class="text-uppercase">Links</h5>
        <ul class="list-unstyled mb-0">
          <li><a href="#" class="text-white text-decoration-none">Home</a></li>
          <li><a href="#" class="text-white text-decoration-none">About</a></li>
          <li><a href="#" class="text-white text-decoration-none">Services</a></li>
          <li><a href="#" class="text-white text-decoration-none">Contact</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div class="col-lg-3 col-md-6 mb-4">
        <h5 class="text-uppercase">Contact</h5>
        <p>Email: info@example.com</p>
        <p>Phone: +20 123 456 789</p>
      </div>

    </div>
  </div>

 
</footer>
        </section>
    </main>


</body>
</html>