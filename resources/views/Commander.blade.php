<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Passer Votre Commande</title>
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
        .form {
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
<h2 class="text-center">Passer Votre Commande</h2>
<form action="{{ route('commander') }}" method="post">
    @csrf
    <div class="form w-25 my-2 p-5 border">
        <div class="mb-3">
            <label class="form-label">Nom complet</label>
            <input type="text" name="fullName" class="form-control" placeholder="Nom complet">
            @error('fullName')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Email">
            @error('email')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Téléphone</label>
            <input type="tel" name="telephone" class="form-control" placeholder="Téléphone">
            @error('telephone')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Adresse</label>
            <input type="text" name="adresse" class="form-control" placeholder="Adresse">
            @error('adresse')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Quantité</label>
            <input type="number" id="quantity" name="quantity" class="form-control" placeholder="Quantité" oninput="calculateTotal()">
            @error('quantity')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Prix unitaire</label>
            <input type="number" id="prix" value="100" name="prix" class="form-control" placeholder="Prix unitaire" oninput="calculateTotal()">
            @error('prix')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Prix total</label>
            <span id="totalPrice"></span>
        </div>
        <div class="d-grid">
            <button class="btn btn-primary" type="submit">Commander</button>
        </div>
    </div>
</form>

<script>
    // Fonction pour calculer le prix total en fonction de la quantité et du prix unitaire
    function calculateTotal() {
        var quantity = document.getElementById('quantity').value;
        var prix = document.getElementById('prix').value;
        var totalPrice = quantity * prix;
        document.getElementById('totalPrice').innerText = "Prix total: " + totalPrice.toFixed(2)+'DH';
    }
</script>
</body>
</html>
