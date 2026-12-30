<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    private const MAX_ATTEMPTS = 5;

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('login'))) {
            $this->merge(['login' => Str::lower(trim($this->input('login')))]);
        }

        $this->merge(['remember' => $this->boolean('remember')]);
    }

    /**
     * Coba masuk dengan email, NIM, atau NIP.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $key = $this->throttleKey();

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $this->fail('auth.throttle', ['seconds' => RateLimiter::availableIn($key)]);
        }

        $login = $this->validated('login');

        $credentials = [
            ...(str_contains($login, '@') ? ['email' => $login] : ['nomor_induk' => Str::upper($login)]),
            'password' => $this->validated('password'),
            'is_active' => true,
        ];

        if (! Auth::attempt($credentials, $this->boolean('remember'))) {
            RateLimiter::hit($key);
            $this->fail('auth.failed');
        }

        RateLimiter::clear($key);
    }

    /**
     * @param  array<string, mixed>  $replace
     */
    private function fail(string $message, array $replace = []): never
    {
        throw ValidationException::withMessages(['login' => __($message, $replace)]);
    }

    private function throttleKey(): string
    {
        return 'login|'.Str::transliterate($this->validated('login')).'|'.$this->ip();
    }
}
