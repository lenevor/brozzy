<?php

namespace App\Http\Requests\Auth;

use Syscodes\Components\Auth\Events\Lockout;
use Syscodes\Components\Core\Http\FormRequest;
use Syscodes\Components\Validation\Rules\Password;
use Syscodes\Components\Support\Facades\Auth;
use Syscodes\Components\Support\Facades\RateLimiter;
use Syscodes\Components\Validation\Exceptions\ValidationException;
use Syscodes\Components\Support\Str;

class LoginRequest extends FormRequest
{
    /**
     * The resolved rate limiting throttle key.
     * 
     * @var string|null
     */
    protected ?string $throttleKey = null;

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string,\Syscodes\Components\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => 'required|string|email',
            'password' => ['required', 'string', 'max:15', Password::default()],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     * 
     * @return void
     *
     * @throws ValidationException
     */
    public function authenticate()
    {
        // $this->ensureIsNotRateLimited();

        $credentials = $this->only('email', 'password');

        if ( ! Auth::attempt($credentials, $this->boolean('remember'))) {
            // RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        //RateLimiter::clear($this->throttleKey());
    }
    
    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited()
    {
        if ( ! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey()
    {
        if ($this->throttleKey !== null) {
            return $this->throttleKey;
        }

        $email = $this->input('email');

        $user = is_string($email) && $email !== ''
            ? Auth::getProvider()->retrieveByCredentials(['email' => $email])
            : null;

        return $this->throttleKey = $user
            ? 'user:'.$user->getAuthIdentifier().'|'.$this->ip()
            : Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}