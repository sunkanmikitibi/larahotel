<?php

use App\Models\User;
use App\Models\Role;
use App\Services\UserService;
use Illuminate\Support\Facades\Hash;

test('can create guest user with secure password', function () {
    // Ensure guest role exists
    Role::factory()->create(['slug' => 'guest', 'name' => 'Guest']);
    
    $userService = new UserService();
    
    $userData = [
        'name' => 'John Doe',
        'email' => 'john@example.com',
    ];
    
    $user = $userService->createGuestUser($userData);
    $user->load('role'); // Load the relationship
    
    expect($user)->toBeInstanceOf(User::class);
    expect($user->name)->toBe('John Doe');
    expect($user->email)->toBe('john@example.com');
    expect($user->role->slug)->toBe('guest');
    
    // Password should be hashed and not equal to original data
    expect($user->password)->not->toBe('');
    expect($user->password)->not->toBe('plaintext');
    expect(Hash::check('password', $user->password))->toBeFalse(); // Should not use simple password
});

test('guest user creation fails with invalid data', function () {
    $userService = new UserService();
    
    // Missing email
    expect(fn() => $userService->createGuestUser([
        'name' => 'John Doe',
    ]))->toThrow(\InvalidArgumentException::class, 'The email field is required.');
    
    // Missing name
    expect(fn() => $userService->createGuestUser([
        'email' => 'john@example.com',
    ]))->toThrow(\InvalidArgumentException::class, 'The name field is required.');
    
    // Duplicate email
    User::factory()->create(['email' => 'existing@example.com']);
    
    expect(fn() => $userService->createGuestUser([
        'name' => 'John Doe',
        'email' => 'existing@example.com',
    ]))->toThrow(\InvalidArgumentException::class);
});

test('can create user with specific role', function () {
    $userService = new UserService();
    $role = Role::factory()->create(['slug' => 'custom_role']);
    
    $userData = [
        'name' => 'Custom User',
        'email' => 'custom@example.com',
        'role_id' => $role->id,
    ];
    
    $user = $userService->createUser($userData);
    $user->load('role'); // Load the relationship
    
    expect($user->role_id)->toBe($role->id);
    expect($user->role->slug)->toBe('custom_role');
});

test('generated password is secure', function () {
    $userService = new UserService();
    
    // Create a test method to access the password generation functionality
    $testUser = $userService->createGuestUser([
        'name' => 'Test User',
        'email' => 'test' . uniqid() . '@example.com',
    ]);
    
    // Check that password was generated and hashed
    expect($testUser->password)->not->toBe('');
    expect($testUser->password)->not->toBe('plaintext');
    expect(strlen($testUser->password))->toBeGreaterThan(50); // Hashed password should be long
});

test('can create user with custom password', function () {
    $userService = new UserService();
    $role = Role::factory()->create(['slug' => 'test_role']);
    
    $userData = [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'role_id' => $role->id,
    ];
    
    $customPassword = 'CustomPassword123!';
    $user = $userService->createUser($userData, $customPassword);
    
    expect(Hash::check($customPassword, $user->password))->toBeTrue();
});

test('user creation respects role existence', function () {
    $userService = new UserService();
    
    expect(fn() => $userService->createUser([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'role_id' => 999, // Non-existent role
    ]))->toThrow(\InvalidArgumentException::class);
});

test('welcome message is set for new users', function () {
    $userService = new UserService();
    
    $userData = [
        'name' => 'John Doe',
        'email' => 'john@example.com',
    ];
    
    $user = $userService->createGuestUser($userData);
    $userService->sendWelcomeEmail($user);
    
    expect(session()->has('welcome_message'))->toBeTrue();
    expect(session('welcome_message'))->toContain('Welcome');
    expect(session('welcome_message'))->toContain('email');
});
