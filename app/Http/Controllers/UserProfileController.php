<?php

namespace App\Http\Controllers;

use App\Models\UserProfile;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function index()
    {
        $users = UserProfile::all();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        // O Laravel vai pegar o 'nome' e 'email' do formulário
        UserProfile::create($request->all());
        return redirect('/');
    }

    public function edit($id)
    {
        $user = UserProfile::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = UserProfile::findOrFail($id);
        $user->update($request->all());
        return redirect('/');
    }

    public function destroy($id)
    {
        UserProfile::findOrFail($id)->delete();
        return redirect('/');
    }
}