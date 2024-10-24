<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>lizashop</title>
    <style>
        body {
            background-image: url('/images/street.jpg');
            background-position: center center;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            margin: 0;
            height: 100vh;
            position: relative;
        }
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7); /* Adjust transparency here */
            pointer-events: none;
            z-index: 1;
        }
        .card{
            background: none
        }
        #star{
            color: rgb(224, 166, 6);
            font-size: 20px
        }
    </style>
    <link rel="stylesheet" href="{{asset('css/products.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    @include('sectionNav')
    @if (session()->has('danger'))
    <x-message type='danger'>
        {{ session('danger') }}
    </x-message>
@else
    @if (session()->has('success'))
        <x-message type='success'>
            {{ session('success') }}
        </x-message>
    @endif
@endif
    <div class="container">
        <form action="{{ route('products') }}" method="GET" class="mb-4">
            <div class="form-row m-2">
                <div class="container col-md-8">
                    <input type="text" name="search" id="barSearch" class="form-control"placeholder="Rechercher par titre...">
                    <button type="submit" class="btn btn-primary m-1">Rechercher</button>
                    <button type="submit" class="btn btn-primary">tout products</button>
                </div>
                <div class="col-md-4">
                </div>
            </div>
        </form>
    
        <div class="row">
            @forelse ($filteredData as $product)
            <div class="col-md-3 mb-4">
                <div class="card  h-100">
                    <img src="{{ asset($product['image']) }}" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">{{ $product['title'] }}</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                        <div class="d-flex">
                            <i id="star" class="fa-solid fa-star"></i>
                            <i id="star" class="fa-solid fa-star"></i>
                            <i id="star" class="fa-solid fa-star"></i>
                            <i id="star" class="fa-solid fa-star"></i>
                            <i id="star"  class="fa-solid fa-star"></i>
                        </div>
                        <div><span>{{$product['newprice']}}<del>{{$product['price']}}</del></span></div>
                        <a href={{route('commanderForm')}} class="btn btn-primary" >Commander</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-md-12">
                <div class="alert alert-warning" role="alert">
                    Aucun produit trouvé.
                </div>
            </div>
            @endforelse
        </div>
    </div>
</body>
</html>