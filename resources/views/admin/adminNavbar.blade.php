<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg" style="background-color:#a7f5e0d7">
        <div class="container-fluid">
          <a class="navbar-brand" style="color:#00000; font-weight:bold; font-size:20px;" href="">Amazing E-Grocery</a>
          <a class="navbar-brand" style="color:#00000; padding-left:45%;" href="/adminHome">Home</a>
          <a class="navbar-brand" style="color:#00000; padding-left: 2%;" href="/orderAdmin/{{Auth::user()->id}}">Cart</a>
          <a class="navbar-brand" style="color:#00000; padding-left: 2%;" href="/profileAdmin/{{Auth::user()->id}}">Profile</a>
          <a class="navbar-brand" style="color:#00000; padding-left: 2%;" href="/accountMaintenance">Account Maintenance</a>
          <a class="navbar-brand" style="color:#00000; padding-left: 2%;" href={{url('/logoutAdmin')}}>Logout</a>
        </div>
      </nav>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>
</body>
</html>
