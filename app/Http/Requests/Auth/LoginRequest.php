<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Email harus berupa alamat email yang valid, mis. nama@gmail.com.',
            'password.required' => 'Password wajib diisi.',
        ];
    }

    private const MAX_ATTEMPTS_PER_IP = 5;

    private const DECAY_SECONDS_PER_IP = 300;

    private const MAX_ATTEMPTS_PER_ACCOUNT = 15;

    private const DECAY_SECONDS_PER_ACCOUNT = 900;

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey(), self::DECAY_SECONDS_PER_IP);
            RateLimiter::hit($this->accountThrottleKey(), self::DECAY_SECONDS_PER_ACCOUNT);

            throw ValidationException::withMessages([
                'email' => 'Email atau password salah. Periksa kembali lalu coba lagi.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        RateLimiter::clear($this->accountThrottleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        $lockedKey = null;

        if (RateLimiter::tooManyAttempts($this->throttleKey(), self::MAX_ATTEMPTS_PER_IP)) {
            $lockedKey = $this->throttleKey();
        } elseif (RateLimiter::tooManyAttempts($this->accountThrottleKey(), self::MAX_ATTEMPTS_PER_ACCOUNT)) {
            $lockedKey = $this->accountThrottleKey();
        }

        if ($lockedKey === null) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($lockedKey);

        throw ValidationException::withMessages([
            'email' => 'Terlalu banyak percobaan masuk. Coba lagi dalam '.max(1, (int) ceil($seconds / 60)).' menit.',
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request (per email + IP).
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }

    /**
     * Get the account-wide throttle key (melindungi dari brute force terdistribusi multi-IP).
     */
    public function accountThrottleKey(): string
    {
        return 'account|'.Str::transliterate(Str::lower($this->string('email')));
    }
}
