@include('admin.adminNavbar')

<table class="table table-bordered" style="margin-top:5%; text-align:center">
    <thead>
        <tr>
            <th scope="col">Account</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
        <tr>
            <th scope="row">{{$user->first_name}}{{$user->last_name}} - {{$user->role->role_name}}</th>
            <td>
                <ul class="list-inline m-0">
                    <li class="list-inline-item">
                        <button class="btn btn-primary btn-sm rounded-0" type="button" data-toggle="tooltip" data-placement="top" title="Add"><a href="/updateAccount/{{ $user->id }}"
                            style="text-decoration: none; color: white">Update Role</a></button>
                    </li>
                    <li class="list-inline-item">
                        <button class="btn btn-danger btn-sm rounded-0" type="button" data-toggle="tooltip" data-placement="top" title="Delete"><a href="/deleteAccount/{{ $user->id }}"
                            style="text-decoration: none; color: white">Delete</a></button>
                    </li>
                </ul>
            </td>
        </tr>
        @endforeach
</table>

<footer style="margin-top:27%" class=" text-center text-lg-start">
    <div class="text-center p-3" style="background-color: #a7f5e0d7;">
      © Amazing E-Grocery 2023
    </div>
  </footer>
