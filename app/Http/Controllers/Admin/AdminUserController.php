<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AdminHelpers;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** add, edit and remove the people who can log in to the admin */
class AdminUserController extends Controller
{
    use AdminHelpers;

    public function index()
    {
        return view('admin.users.index', [
            'users' => User::where('is_admin', true)->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User]);
    }

    public function store(Request $request)
    {
        $data = $this->validateMn($request, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        User::create($data + ['is_admin' => true]);

        return redirect()->route('admin.users.index')->with('success', "Admin \"{$data['name']}\" added.");
    }

    public function edit(User $user)
    {
        abort_unless($user->is_admin, 404);
        if ($user->is(auth()->user())) {
            return redirect()->route('admin.account.edit');
        }

        return view('admin.users.form', ['user' => $user]);
    }

    public function update(Request $request, User $user)
    {
        abort_unless($user->is_admin, 404);
        abort_if($user->is($request->user()), 403);

        $data = $this->validateMn($request, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Admin saved.');
    }

    public function destroy(Request $request, User $user)
    {
        abort_unless($user->is_admin, 404);

        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot remove yourself.');
        }
        if (User::where('is_admin', true)->count() <= 1) {
            return back()->with('error', 'At least one admin must remain.');
        }

        DB::table('sessions')->where('user_id', $user->id)->delete();
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', "Admin \"{$user->name}\" removed.");
    }
}
