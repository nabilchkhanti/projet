<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge"> 
    <title>Contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        h1{
            color: #fff;
        }
        body {
    background-image: url('/images/background.jpg');
    background-position: center center;
    background-size: cover;
    margin: 0;
    height: 100vh;
    position: relative;
}
body::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7); /* Adjust transparency here */
    pointer-events: none;
    z-index: 1;
}
h5{
    color: #fff
}
    </style>
</head>
<body>
    @include('sectionNav')
   <span class="text-secondary">Bienvenue chez Lizashop, votre boutique en ligne pour la mode, les accessoires et les produits de beauté. Profitez de produits de qualité, d'offres exclusives et d'une livraison rapide. Faites de votre shopping une expérience agréable avec Lizashop!</span>
   <h5>le Numero de Telephone : 0547804610</h5>
   <h5>l'address : avenue ibn tofil rue skoura n*340</h5>
</body>
</html>