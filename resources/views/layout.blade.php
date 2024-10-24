<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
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
    </style>
</head>
<body>
</body>
</html>