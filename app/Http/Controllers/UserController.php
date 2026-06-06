<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = DB::table('users')->get();

        return view('users', compact('users'));
    }

    public function create()
    {
        DB::table('users')->insert([
            'name' => $_POST['name'],
            'email' => $_POST['email'],
            'password' => bcrypt($_POST['password'])
        ]);

        return redirect()->back();
    }

    public function destroy($id)
    {
        $user = User::find($id);
    
        $user->delete();
    
        return redirect()->back();
    }

    public function edit($id)
    {
        $user = User::find($id);
    
        $users = User::all();
    
        return view('users', compact('user', 'users'));
    }

    public function update()
{
    $id = $_POST['id'];

    $user = User::find($id);

    $user->name = $_POST['name'];
    $user->email = $_POST['email'];

    $user->save();

    return redirect('users');
}
}