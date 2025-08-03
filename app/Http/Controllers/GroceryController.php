<?php

namespace App\Http\Controllers;

use App\Models\Gender;
use App\Models\Item;
use App\Models\Order;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class GroceryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function userHome(User $user)
    {
        if(auth()->user()->role_id == 1){
            $item = Item::paginate(8);
            return view('userHome', compact('item'));

        }
        else if(auth()->user()->role_id > 1){
            $item = Item::paginate(8);
            return view('admin.adminHome', compact('item'));
        }
        else {
            return redirect('/');
        }
    }

    public function adminHome()
    {
        $item = Item::paginate(8);
        return view('admin.adminHome', compact('item'));
    }

    public function signin()
    {
        return view('login');
    }

    public function signup()
    {
        $role = Role::all();
        $gender = Gender::all();
        return view('register', compact('role', 'gender'));
    }

    public function addPeople(Request $request){
        $this->validate($request, [
            'role_id'=>'required',
            'gender_id'=>'required',
            'first_name' => 'required | max:25',
            'last_name' => 'required | max:25',
            'email' => 'required | email | unique:users,email',
            'password' => [
                'required',
                'min:8',
                'regex:/[0-9]/',
            ],
        ]);

        $first_name =$request->first_name;
        $last_name =$request->last_name;
        $email=$request->email;
        $role_id = $request->role_id;
        $display_picture_link=$request->file('file');
        $password=$request->password;
        $gender_id=$request->gender_id;


        DB::table('users')->insert([
            'role_id'=>$role_id,
            'gender_id'=>$gender_id,
            'first_name'=> $first_name,
            'last_name' => $last_name,
            'email'=>$email,
            'display_picture_link' => $display_picture_link->getClientOriginalName(),
            'password'=>bcrypt($password)
        ]);



        Storage::putFileAs('/public/img',$display_picture_link,$display_picture_link->getClientOriginalName());

        $credential = [
            'email'=>$request->email,
            'password'=>$request->password
        ];

        if(Auth::attempt($credential)){
            return redirect('/home')->with('login_failed', 'Wrong Email/Password. Please Check Again');
        }
    }

    public function newSignin(Request $request){
        $this->validate($request, [
            'email'=>'required',
            'password'=>'required|alpha_num|min:8'
        ]);

        $credential = [
            'email'=>$request->email,
            'password'=>$request->password
        ];

        if(Auth::attempt($credential)){
            $request -> session()->regenerate();

            return redirect('/home')->with('login_failed', 'Wrong Email/Password. Please Check Again');
        }

        else{
            return redirect()->back()->with('login_failed', 'Wrong Email/Password. Please Check Again');
        }
    }

    public function viewDetail($id){
        $items = Item::find($id);
        return view('itemDetail', ['items' => $items]);
    }

    public function viewDetailAdmin($id){
        $items = Item::find($id);
        return view('admin.itemDetailAdmin', ['items' => $items]);
    }

    public function order($id){
        $orders=DB::table('orders')
        ->select('item_id','item_name','price','image')
        ->join('items','items.id','=','orders.item_id')
        ->join('users','users.id','=','orders.user_id')
        ->where('orders.user_id',$id)->get();
        return view('cart', compact('orders'));
    }

    public function orderAdmin($id){
        $orders=DB::table('orders')
        ->select('item_id','item_name','price','image')
        ->join('items','items.id','=','orders.item_id')
        ->join('users','users.id','=','orders.user_id')
        ->where('orders.user_id',$id)->get();
        return view('admin.cartAdmin', compact('orders'));
    }

    public function addOrder(Request $request, $id)
    {
        $user_id=Auth::user()->id;

        DB::table('orders')->insert([
           'user_id'=>$user_id,
           'item_id' => $id,
        ]);


       return redirect()->back();
    }

    public function addOrderAdmin(Request $request, $id)
    {
        $user_id=Auth::user()->id;

        DB::table('orders')->insert([
           'user_id'=>$user_id,
           'item_id' => $id,
        ]);


       return redirect()->back();
    }

    public function checkout(){
        $orders = Order::all();

        foreach ($orders as $order) {
            DB::table('orders')->delete();
        }

        return view('successPage');
    }

    public function checkoutAdmin(){
        $orders = Order::all();

        foreach ($orders as $order) {
            DB::table('orders')->delete();
        }

        return view('admin.successAdmin');
    }

    public function delete($id){
        DB::table('orders')
            ->join('items','items.id','=','orders.item_id')
            ->where('items.id',$id)->delete();

        return redirect()->back();
    }

    public function deleteAdmin($id){
        DB::table('orders')
            ->join('items','items.id','=','orders.item_id')
            ->where('items.id',$id)->delete();

        return redirect()->back();
    }

    public function logout(){
        Auth::logout();
        return view('logOut');
    }

    public function logoutAdmin(){
        Auth::logout();
        return view('admin.logOutAdmin');
    }

    public function profile($id){
        $user = User::find($id);
        $roles = DB::table('roles')->join('users','users.role_id','=','roles.id')->where('users.id', $id)->get();
        return view('userProfile', compact('user', 'roles'));
    }

    public function profileAdmin($id){
        $user = User::find($id);
        $roles = DB::table('roles')->join('users','users.role_id','=','roles.id')->where('users.id', $id)->get();
        return view('admin.adminProfile', compact('user', 'roles'));
    }

    public function updateProfile(Request $request, $id){
        $user = User::find($id);
        $user->gender_id = $request->gender_id;
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->email = $request->email;
        $file = $request->file('file');
        $imagename = $file->getClientOriginalName();
        Storage::putFileAs('public/images/', $file, $imagename);
        $url = 'public/images/'.$imagename;
        $user->display_picture_link = $url;
        if(!($request->password == $request->confirmPassword)){
            return redirect()->back()->with("error","Your password does not matches.");
        }else{
            $user->password = bcrypt($request->password);
            $user->date_joined = Carbon::now()->setTimezone('Asia/Jakarta');
            $user->save();
            return view('save');
        }

        return redirect()->back();
    }

    public function updateProfileAdmin(Request $request, $id){
        $user = User::find($id);
        $user->gender_id = $request->gender_id;
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->email = $request->email;
        $file = $request->file('file');
        $imagename = $file->getClientOriginalName();
        Storage::putFileAs('public/images/', $file, $imagename);
        $url = 'public/images/'.$imagename;
        $user->display_picture_link = $url;
        if(!($request->password == $request->confirmPassword)){
            return redirect()->back()->with("error","Your password does not matches.");
        }else{
            $user->password = bcrypt($request->password);
            $user->date_joined = Carbon::now()->setTimezone('Asia/Jakarta');
            $user->save();
            return view('admin.saveAdmin');
        }

        return redirect()->back();
    }

    public function maintenance()
    {
        $users = User::all();
        return view('admin.maintenance', compact('users'));
    }

    public function updateRole(Request $request, $id){
        $user = User::find($id);
        $user->role_id = $request->role_id;
        $user->save();

        return redirect('/accountMaintenance');
    }

    public function updateAccount($id){
        $user = User::find($id);
        return view('admin.roleUpdate', compact('user'));
    }

    public function deleteAccount($id){
        DB::table('users')
            ->where('users.id',$id)->delete();

        return redirect()->back();
    }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
