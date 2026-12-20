<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\Concerns\ThrottlesFormRequests;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;

class AdminTokenRequest extends FormRequest
{
    use ThrottlesFormRequests;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['required', 'string', 'max:100'],
        ];
    }

    public function ensureIsNotRateLimited(): void
    {
        $this->ensureActionIsNotRateLimited(
            'admin-mobile-token',
            5,
            field: 'email',
            customMessage: 'Too many login attempts. Please try again later.',
            onLockout: fn () => event(new Lockout($this))
        );
    }

    public function hitRateLimiter(): void
    {
        $this->hitActionRateLimiter('admin-mobile-token', 60);
    }

    public function clearRateLimiter(): void
    {
        $this->clearActionRateLimiter('admin-mobile-token');
    }
}
