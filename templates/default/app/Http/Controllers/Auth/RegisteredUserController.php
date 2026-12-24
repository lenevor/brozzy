<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\UserService;
use Syscodes\Components\Auth\Events\Registered;
use Syscodes\Components\Support\Facades\Auth;
use Syscodes\Components\Support\Facades\Hash;
use Syscodes\Components\Validation\Exceptions\ValidationException;

class RegisteredUserController extends Controller
{
    /**
     * Constructor. Create new RegisteredUserController instance.
     */
    public function __construct(protected UserService $user)
    {
    }

    /**
     * Display the registration view.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(RegisterRequest $request)
    {  
        $validated = $request->validated();

        $validated['password'] = Hash::make($request->password);

        $user = $this->user->insert($validated);

        event(new Registered($user));

        Auth::login($user);
         
        return redirect(route('dashboard', forced: false));
    }
}