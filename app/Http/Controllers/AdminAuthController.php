<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
class AdminAuthController extends Controller
{
 
    public function register(Request $request)
    {
      User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password)
      ]);
      return redirect('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if (Auth::attempt( credentials: $credentials)) {
           
          
            return redirect()->intended(route('index'));
        }
    
      }

      protected function redirectTo($request)
{
    if (!$request->expectsJson()) {
        return route('login'); // or 'admin/login' if needed
    }

}
}