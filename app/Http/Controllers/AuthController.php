<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


class AuthController extends Controller
{
    public function showRegister() {
        return view('auth.showRegister');
    }
    public function showLogin() {
        return view('auth.showLogin');
    }

public function register(Request $request) {
    // 1. Hubi xogta (Validation)
    $validated = $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email|unique:users,email', // unique waxay hubisaa inaan qof kale email-kan lahayn
        'password' => 'required|string|min:8'
    ]);

    // 2. CUSBOONAYSIIN: Password-ka ka dhig Hashed (Secret)
    $validated['password'] = Hash::make($request->password);

    // 3. Abuuri User-ka
    $user = User::create($validated);

    // 4. Toos u gali (Login) ka dibna u dir bogga ardayda
    Auth::login($user);
    return redirect()->route('students.index');
}
  public function login(Request $request) {
    $validated = $request->validate([
        'email' => 'required|email',
        'password' => 'required|string'
    ]);

    if(Auth::attempt($validated)) {
        // Tani waa midka xallinaya in session-ka la aqoonsado
        $request->session()->regenerate(); 
        
        return redirect()->intended(route('students.index'));
    }

    return back()->withErrors(['email' => 'Xogtu waa khaldan tahay']);
}

    public function logout() {
        Auth::logout();
        return redirect()->route('showLogin');
    }
}


