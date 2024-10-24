<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ajouter</title>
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>
<body>
    @include('sectionNav')
    <h2 class="text-center">Créez votre compte</h2>
    <form class="container-fluid" action="{{route('store')}}" method="POST">
        @csrf
        <div class="form-group">
          <label for="exampleInputEmail1">votre username</label>
          <input type="text" class="form-control w-50" name="username" value="{{old('username')}}" aria-describedby="emailHelp" placeholder="votre username">
          @error('username')      
          <div class="text-danger">{{$message}}</div>
        </div>
          @enderror
        <div class="form-group">
          <label for="exampleInputEmail1">Email address</label>
          <input type="email" class="form-control w-50" name="email" aria-describedby="emailHelp" placeholder="Enter email">
          @error('email')
            <div class="text-danger">
              {{$message}}
            </div>
          @enderror
        </div>
        <div class="form-group">
          <label for="exampleInputPassword1">Password</label>
          <input type="password" class="form-control w-50" name="password" placeholder="Password">
          @error('password')
          <div class="text-danger">
            {{$message}}
          </div>
        @enderror
        </div>
        <div class="form-group">
          <label for="exampleInputPassword1">confirmation Password</label>
          <input type="password" class="form-control w-50" name="password_confirmation" placeholder="confirmation  Password">
        </div>
        <div class="form-check">
          <input type="checkbox" class="form-check-input" id="exampleCheck1">
          <label class="form-check-label" for="exampleCheck1">Check me out</label>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
</body>
</html>


