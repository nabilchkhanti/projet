<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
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
       h2{
          color:white ;
        }
    </style>
    <link rel="stylesheet" href="{{asset('css/login.css')}}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>
<body>
  @include('sectionNav')
    <h2 class="text-center">Connectez-vous à votre compte</h2>
    <form action="{{route('login')}}" method="post">
      @csrf
    <div class="form w-25 my-2  p-5 border">
    <div class="mb-3">
        <label class="form-label">Email address</label>
        <input type="email" name="email" class="form-control" placeholder="Email address" >
        @error('email')
         <div class="text-danger">{{$message}}</div> 
        @enderror
      </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
        <input type="password" class="form-control" name="password" placeholder="password">
      </div>
      <div class="d-grid">
      <button class="btn btn-primary ">connexion</button>
      <span>Vous n'avez pas de compte ? <a href="{{route('profile.create')}}">S'inscrire</a></span>
    </div>
    </div>
</form>
</body>
</html>