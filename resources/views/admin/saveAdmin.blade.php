@include('admin.adminNavbar')

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="{{ asset('css/home.css') }}" rel="stylesheet">
</head>

<body>
        <div style="background-image: url(assets/bg2.jpg)" class="BG">
            <div class="bg-content" style="color: #FFE03E; font-style: oblique;">
                <h1>Saved!</h1>
                <a style="color:#FFE03E"href="/home">Back to Home Page</a>
            </div>
        </div>
        @include('footer')
</body>
</html>
