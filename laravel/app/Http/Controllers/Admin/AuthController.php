<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\AdminHelpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    use AdminHelpers;

    public function show()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $data = $this->validateMn($request, [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], ['password' => 'Нууц үг']);

        $ok = Auth::attempt(['email' => $data['email'], 'password' => $data['password'], 'is_admin' => true], $request->boolean('remember'));
        if (! $ok) {
            throw ValidationException::withMessages(['email' => 'Имэйл эсвэл нууц үг буруу байна.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Та системээс гарлаа.');
    }
}
