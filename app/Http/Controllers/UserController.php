<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // عرض كل المستخدمين
    public function index()
    {
        $users = User::all();
        return view('users.index', ['users' => $users]);
    }

    // نموذج إنشاء مستخدم
    public function create()
    {
        return view('users.create');
    }

    // حفظ مستخدم جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|string|max:50',
        ]);

        User::create($validated); // password يُشفّر تلقائياً عبر casts()

        return redirect('/db/users')->with('success', 'User created successfully');
    }

    // عرض مستخدم واحد
    public function show(User $user)
    {
        return view('users.show', ['user' => $user]);
    }

    // نموذج تعديل مستخدم
    public function edit(User $user)
    {
        return view('users.edit', ['user' => $user]);
    }

    // تحديث مستخدم
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|string|max:50',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = $request->password; // يُشفّر تلقائياً
        }

        $user->update($validated);

        return redirect('/db/users')->with('success', 'User updated successfully');
    }

    // حذف مستخدم
    public function destroy(User $user)
    {
        $user->delete();
        return redirect('/db/users')->with('success', 'User deleted successfully');
    }
}
