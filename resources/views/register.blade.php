<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <title>Document</title>
</head>

<body>
    <nav class="navbar navbar-expand-lg" style="background-color:#a7f5e0d7">
        <div class="container-fluid">
            <a class="navbar-brand" style="color:#00000; font-weight:bold; font-size:20px;" href="">Amazing
                E-Grocery</a>
        </div>
    </nav>
    <section class="BG"
        style="background-image: linear-gradient(rgba(67, 68, 71, 0.7), rgba(67, 68, 71, 0.7)), url(assets/bg2.jpg);">
        <div class="gradient-custom">
            <div class="container py-5 h-100">
                <div class="row justify-content-center align-items-center h-100">
                    <div class="col-12 col-lg-9 col-xl-7">
                        <div class="card shadow-2-strong card-registration" style="border-radius: 15px;">
                            <div class="card-body p-4 p-md-5">
                                <h3 class="mb-4 pb-2 pb-md-0 mb-md-5">Registration</h3>
                                <form action={{ url('/signup') }} method="POST" enctype="multipart/form-data">
                                    {{ csrf_field() }}
                                    <div class="row">
                                        <div class="col-md-6 mb-4">

                                            <div class="form-outline">

                                                <input name="first_name" type="text" id="first_name"
                                                class="form-control form-control-lg">
                                            @error('first_name')
                                                {{ $message }}
                                            @enderror
                                            </div>
                                            <label class="form-label" for="firstName">First Name</label>
                                        </div>
                                        <div class="col-md-6 mb-4">

                                            <div class="form-outline">
                                                <input name="last_name" type="text" id="last_name"
                                                class="form-control form-control-lg" />
                                            @error('last_name')
                                                {{ $message }}
                                            @enderror
                                            </div>
                                            <label class="form-label" for="lastName">Last Name</label>
                                        </div>
                                    </div>

                                    <div class="row">

                                        <div class="col-md-6 mb-4 d-flex align-items-center">
                                            <div class="form-outline datepicker w-100">
                                                <input name="email" type="email" id="email"
                                            class="form-control form-control-lg" placeholder="example@example.com" />
                                        @error('email')
                                            {{ $message }}
                                        @enderror
                                            </div>

                                        </div>
                                        <div class="col-md-6 mb-4">
                                            <div class="d-flex align-items-center">

                                                <select name="role_id" id="role_id" class="select form-control-lg">
                                                    <option value="1">User</option>
                                                    <option value="2">Admin</option>
                                                </select>

                                            </div>
                                            <label class="form-label select-label">Role</label>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-4 pb-2">
                                                <h6 class="mb-2 pb-1">Gender: </h6>

                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="gender_id" id="gender_id"
                                                    value="2" />
                                                <label class="form-check-label" for="gender_desc">Female</label>
                                                </div>

                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="gender_id" id="gender_id"
                                            value="1" />
                                        <label class="form-check-label" for="gender_id">Male</label>
                                                </div>

                                            </div>
                                            <div class="col-md-6 mb-4 pb-2">

                                                <input name="file" id="file" class="form-control form-control-lg"
                                                type="file" /> <label class="" for="">Display
                                                    Picture</label>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-4">

                                                <div class="form-outline">

                                                    <input name="password" type="password" id="password"
                                                class="form-control form-control-lg" placeholder="" />
                                            @error('password')
                                                {{ $message }}
                                            @enderror
                                                </div>
                                                <label class="form-label" for="password">Password</label>
                                            </div>
                                            <div class="col-md-6 mb-4">

                                                <div class="form-outline">
                                                    <input name="confirmPassword" type="password" id="confirmPassword"
                                                class="form-control form-control-lg" placeholder="" />
                                            @error('confirmPassword')
                                                {{ $message }}
                                            @enderror
                                                </div>
                                                <label class="form-label" for="confirmPassword">Confirm Password</label>
                                            </div>
                                        </div>

                                        <div class="mt-4 pt-2" style="text-align:center">
                                            <input class="btn btn btn-lg" type="submit"
                                                style="background-color: #FFE03E;" value="Submit" />
                                        </div>
                                        <a style="text-align:center" href="/signin">Already have an Account?</a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous">
    </script>
</body>

</html>
