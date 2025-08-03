@include('admin.adminNavbar')

<div class="card">
    <form action="/updateRole/{{ $user->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        {{ method_field('PUT') }}
        <div class="card-body">
            <h5 class="card-title">{{$user->first_name}} {{$user->last_name}}</h5>
            <div class="d-flex">
                <p style="justify-content:space-between" class="card-text">Role</p>
                <select name="role_id" id="role_id" style="margin-left:5%" class="select">
                    <option value="1">Admin</option>
                    <option value="2">User</option>
                </select>

            </div>
            <button style="background-color: #FFE351; color:black; margin-left:2% ;margin-top:3%" type="save"
                class="btn btn btn-lg">Save</button>
        </div>
</div>
</form>

<footer style="margin-top:28%" class=" text-center text-lg-start">
    <div class="text-center p-3" style="background-color: #a7f5e0d7;">
        © Amazing E-Grocery 2023
    </div>
</footer>
