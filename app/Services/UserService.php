<?php

namespace App\Services;

use App\Mail\BookingConfirmationMail;
use App\Models\Booking;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class UserService
{
    /**
     * Create a new guest user with a secure random password.
     *
     * @param  array<string, string>  $userData
     * @return array{user: User, password: string}
     */
    public function createGuestUser(array $userData): array
    {
        $validator = Validator::make($userData, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
        ]);

        if ($validator->fails()) {
            throw new \InvalidArgumentException($validator->errors()->first());
        }

        $guestRole = Role::where('slug', 'guest')->first();

        if (!$guestRole) {
            $guestRole = Role::create([
                'name' => 'Guest',
                'slug' => 'guest',
                'description' => 'Hotel guest with limited access',
            ]);
        }

        $plainPassword = $this->generateSecurePassword();

        $user = User::create([
            'name' => $userData['name'],
            'email' => $userData['email'],
            'password' => Hash::make($plainPassword),
            'role_id' => $guestRole->id,
        ]);

        return ['user' => $user, 'password' => $plainPassword];
    }

    /**
     * Generate a secure random password.
     */
    private function generateSecurePassword(): string
    {
        return Str::password(12, true, true, true, false);
    }

    /**
     * Create user with specific password (for admin use only).
     */
    public function createUser(array $userData, string $password = null): User
    {
        $validator = Validator::make($userData, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'role_id' => 'required|exists:roles,id',
        ]);

        if ($validator->fails()) {
            throw new \InvalidArgumentException($validator->errors()->first());
        }

        return User::create([
            'name' => $userData['name'],
            'email' => $userData['email'],
            'password' => Hash::make($password ?? $this->generateSecurePassword()),
            'role_id' => $userData['role_id'],
        ]);
    }

    /**
     * Send a booking confirmation email containing the guest's login credentials and stay details.
     */
    public function sendWelcomeEmail(User $user, string $plainPassword, Booking $booking): void
    {
        Mail::to($user->email)->send(new BookingConfirmationMail($user, $plainPassword, $booking));
    }
}
