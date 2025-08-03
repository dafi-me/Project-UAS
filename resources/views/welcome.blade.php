@extends('navbar')

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="{{ asset('css/home.css') }}" rel="stylesheet">
    <title>Document</title>
</head>

<body>
    @section('content')
        <div class="BG" style="background-image: url(assets/bg2.jpg);">
            <div class="bg-content" style="color: #FFE03E; font-style: oblique;">
                <h1>Find and Buy Your Grocery Here!</h1>
            </div>
        </div>
        @include('footer')
    @endsection
</body>
</html>

