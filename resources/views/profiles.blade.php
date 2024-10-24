<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>tout profiles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>
<body>
  @include('sectionNav')
  @auth
  @if (auth()->user()->role === 'admin')
     <div class="alert alert-success ">Admin {{auth()->user()->username}}</div>
     <div class="alert alert-success "><span>Le Nombre Total des Profiles Créer : {{$countUsers}}</span></div>
     <div class="alert alert-success "><span>Le Nombre Total des Products Ajouter  : {{$countProducts}}</span></div>
     <div class="alert alert-success "><span>Le Nombre Total des Commandes Passer : {{$countCommandes}}</span></div>
     {{-- <div class="alert alert-success "><div><span>Le Nombre Total des Commandes Passer : {{$countCommandes}}</span></div>
     <div><span>Le Nombre Total des Profiles Creer : {{$countUsers}}</span></div>
     <div><span>Le Nombre Total des Products Ajouter  : {{$countProducts}}</span></div>
    </div> --}}
    <h1>tout les profiles</h1>
    @if (session()->has('success'))
       <x-message type='success'>
         {{session('success')}}
       </x-message>
     
    @endif
    <table class="table">
        <thead>
          <tr>
            <th scope="col">#id</th>
            <th scope="col">nom</th>
            <th scope="col">email</th>
            <th scope="col">action</th>
            <th scope="col">action</th>
          </tr>
        </thead>
        <tbody>
         @foreach ($profiles as $profile )
         <tr>
            <th scope="row">{{$profile['id']}}</th>
            <td>{{$profile['username']}}</td>
            <td>{{$profile['email']}}</td>
            <td><a href="{{route('profile.show',$profile['id'])}}">afficher plus</a></td>
            <td><form action="{{ route('profile.destroy', $profile->id) }}" method="POST">
              @method('DELETE')
              @csrf
              <button type="submit" class="btn btn-danger">Supprimer</button>
          </form>
          <form action="{{route('edit',$profile->id)}}" method="GET">
            @csrf
            <button class="btn btn-warning">Modifier</button>
          </form>
        </td>
          </tr>
         @endforeach
        </tbody>
      </table>
    {{$profiles->links()}}
    @endif
    @endauth
</body>
</html>