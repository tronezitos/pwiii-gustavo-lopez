<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminSessionController extends Controller
{
    public function create() { return view('admin.login'); }

    public function store(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string', 'max:200']]);
        $email = (string) config('yugioh.admin_email');
        $hash = (string) config('yugioh.admin_password_hash');
        abort_if($email === '' || $hash === '', 503, 'Configure YUGIOH_ADMIN_EMAIL e YUGIOH_ADMIN_PASSWORD_HASH no .env.');
        if (! hash_equals(mb_strtolower($email), mb_strtolower($data['email'])) || ! Hash::check($data['password'], $hash)) {
            return back()->withErrors(['email' => 'Credenciais inválidas.'])->onlyInput('email');
        }
        $request->session()->regenerate();
        $request->session()->put('yugioh_admin', true);
        return redirect()->route('admin.cards.index');
    }

    public function destroy(Request $request)
    {
        $request->session()->forget('yugioh_admin');
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
