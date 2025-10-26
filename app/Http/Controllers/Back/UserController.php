<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {

        $users = User::all();
        return view('back.user.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|unique:users,name',
            'email'    => 'required|unique:users,email',
            'password' => 'required|min:8',
            'role'     => 'required|in:admin,panitia',
        ]);

        User::create([
            'name'     => $request->input('name'),
            'email'    => $request->input('email'),
            'password' => bcrypt($request->input('password')),
            'role'     => $request->input('role'),
        ]);

        return redirect()->route('user.index')->with('success', 'User created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'     => 'required|unique:users,name,' . $id,
            'email'    => 'required|unique:users,email,' . $id,
            'role'     => 'required|in:admin,panitia',
        ]);

        $user = User::findOrFail($id);

        $user->update([
            'name'     => $request->input('name'),
            'email'    => $request->input('email'),
            'password' => $request->has('password') ? bcrypt($request->input('password')) : $user->password,
            'role'     => $request->input('role'),
        ]);

        return redirect()->route('user.index')->with('success', 'User updated successfully.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return redirect()->route('user.index')->with('success', 'User deleted successfully.');
    }
}
