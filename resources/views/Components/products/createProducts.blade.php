<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Commander loading...</title>
    <style>
        body {
            background-image: url('/images/shop.jpg');
            background-position: center center;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            margin: 0;
            height: 100vh;
            position: relative;
        }
        .form{
          margin: 16rem 16rem;
          border-radius: 20px;
        }
    </style>
    <link rel="stylesheet" href="{{asset('css/login.css')}}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>
<body>
  @include('sectionNav')
    <h2 class="text-center">Ajouter un Produit </h2>
    <form action="{{route('Ajouter')}}" method="post" enctype="multipart/form-data" >
      @csrf
    <div class="form w-25 my-2  p-5 border">
    <div class="mb-3">
        <label class="form-label"> Title de produit</label>
        <input type="text" name="title" class="form-control" placeholder="Title de produit" >
        @error('text')
         <div class="text-danger">{{$message}}</div> 
        @enderror
      </div>
    <div class="mb-3">
        <label class="form-label"> description</label>
        <input type="text" name="description" class="form-control" placeholder="description" >
      </div>
    <div class="mb-3">
        <label class="form-label"> prix</label>
        <input type="text" name="prix" class="form-control" placeholder="prix" >
      </div>
    <div class="mb-3">
        <label class="form-label"> sold  prix</label>
        <input type="text" name="sold_prix" class="form-control" placeholder="sold prix" >
      </div>
    <div class="mb-3">
        <label class="form-label"> image </label>
        <input type="file" name="image" class="form-control" >
      @error('image')      
      <div class="text-danger">{{$message}}</div>
      @enderror
    </div>
      <div class="d-grid">
      <button class="btn btn-primary" type="submit">Commander </button>
    </div>
    </div>
</form>
</body>
</html>