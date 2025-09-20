<?php namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Contracts\Auth\Registrar;
use Illuminate\Foundation\Auth\AuthenticatesAndRegistersUsers;
use Illuminate\Support\Str;
use Illuminate\Http\Request; 
use Socialite;


use Auth;
use App\User;

class AuthController extends Controller
{
    use AuthenticatesAndRegistersUsers;

    protected $redirectPath = '/dashboard';

    public function __construct(Guard $auth, Registrar $registrar)
    {
        $this->auth = $auth;
        $this->registrar = $registrar;

        $this->middleware('guest', ['except' => 'getLogout']);
    }

    public function getLogout()
    {
        Auth::logout();   
        return redirect('/auth/login'); 
    }
	public function redirectToGoogle()
{
    $google = \Socialite::driver('google')
        ->scopes(['openid', 'profile', 'email'])
        ->redirect();

    // Add `prompt=select_account` manually to the redirect URL
    $targetUrl = $google->getTargetUrl() . '&prompt=select_account';

    return redirect()->away($targetUrl);
}

  public function handleGoogleCallback()
	{
    $googleUser = \Socialite::driver('google')->user();

    $user = \App\User::firstOrCreate(
        ['email' => $googleUser->getEmail()],
        [
            'name'     => $googleUser->getName() ?: 'Google User',
            'password' => bcrypt(str_random(16)), // Always generate a password
        ]
    );

    \Auth::login($user);

    return redirect($this->redirectPath);
	}


    public function forgotPass()
{
    return view('auth.reset');
}

public function resetPass(Request $request)
{
    // Validate input
    $this->validate($request, [
        'email' => 'required|email',
        'new_password' => 'required|min:6|confirmed',
    ]);

    // Check if user exists
    $user = \App\User::where('email', $request->email)->first();

    if (!$user) {
        // Email not found
        return back()->with('error', 'This email does not exist in our records.');
    }

   if (empty($user->password)) {
    return back()->with('error', 'This account was registered using Google Sign-In. Please log in with Google instead.');
    }
    
    
    // Update password
    $user->password = bcrypt($request->new_password);
    $user->save();

    return redirect('auth/reset')->with('success', 'Password has been reset! You can now log in.');
}



   
}
