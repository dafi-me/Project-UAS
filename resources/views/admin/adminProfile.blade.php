@include('admin.adminNavbar')

<section class="B">
    <div class="gradient-custom">
        <div class="container py-5 h-100">
            <div class="row justify-content-center align-items-center h-100">
                <div class="col-12 col-xl-7">
                    <div class="" style="border-radius: 15px;">
                        <div class="">
                            <div class="p-md-4" >
                                <img style="width: 50%; height: 50%; margin-left:170px" src="https://www.mabbott.ca/wp-content/uploads/2015/06/profile-390x390.jpg" class="img-fluid rounded-start" alt="...">
                            </div>
                            <form action="/updateProfileAdmin/{{$user->id}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                {{method_field('PUT')}}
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
                                            class="form-control form-control-lg"/>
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
                                        class="form-control form-control-lg" />
                                    @error('email')
                                        {{ $message }}
                                    @enderror
                                            <label for="email" class="form-label">Email</label>
                                        </div>

                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="d-flex align-items-center">

                                            <select class="select form-control-lg">
                                                @foreach ($roles as $role )
                                                    <h2>{{$role->role_name}}</h2>
                                                @endforeach
                                            </select>

                                        </div>
                                        <label class="form-label select-label">Role</label>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-4 pb-2">
                                            <h6 class="mb-2 pb-1">Gender: </h6>

                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="gender_id"
                                                    id="femaleGender" value="2" />
                                                <label class="form-check-label" for="femaleGender">Female</label>
                                            </div>

                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="gender_id"
                                                    id="maleGender" value="1" />
                                                <label class="form-check-label" for="maleGender">Male</label>
                                            </div>

                                        </div>
                                        <div class="col-md-6 mb-4 pb-2">

                                            <input name="file" id="file" class="form-control form-control-lg"
                                            type="file" />
                                        @error('file')
                                            {{ $message }}
                                        @enderror <label class="" for="">Display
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
                                            <label class="form-label" for="firstName">Password</label>
                                        </div>
                                        <div class="col-md-6 mb-4">

                                            <input name="confirmPassword" type="password" id="confirmPassword"
                                            class="form-control form-control-lg" placeholder="" />
                                        @error('confirmPassword')
                                            {{ $message }}
                                        @enderror
                                            <label class="form-label" for="lastName">Confirm Password</label>
                                        </div>
                                    </div>

                                    <div class="mt-4 pt-2" style="text-align:center">
                                        <button type="save" style="background-color: #FFE03E;" class="btn btn btn-lg">Save</button>
                                    </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@include('footer')
