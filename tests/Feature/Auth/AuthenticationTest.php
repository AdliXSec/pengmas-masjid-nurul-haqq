<?php

use App\Models\User;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});

test('the login page uses the masjid design in indonesian', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee('Masuk ke dashboard')
        ->assertSee('Nurul Haqq')
        ->assertSee('images/beranda/hero-masjid-pintu-1200.jpg', false)
        ->assertDontSee('Forgot your password?')
        ->assertDontSee('Remember me');
});

test('failed logins show an indonesian message', function () {
    $user = User::factory()->create();

    $this->from('/login')
        ->post('/login', ['email' => $user->email, 'password' => 'salah'])
        ->assertRedirect('/login')
        ->assertSessionHasErrors(['email' => 'Email atau password salah. Periksa kembali lalu coba lagi.']);

    $this->from('/login')
        ->post('/login', ['email' => '', 'password' => ''])
        ->assertSessionHasErrors(['email' => 'Email wajib diisi.', 'password' => 'Password wajib diisi.']);
});

test('login endpoint enforces http 429 rate limit per email and ip', function () {
    $user = User::factory()->create();

    for ($attempt = 1; $attempt <= 5; $attempt++) {
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password-salah-'.$attempt,
        ])->assertRedirect()
            ->assertHeader('X-RateLimit-Limit');
    }

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password-salah-6',
    ])->assertStatus(429)
        ->assertHeader('Retry-After');
});

test('login endpoint blocks password spraying across different emails from the same ip', function () {
    for ($attempt = 1; $attempt <= 10; $attempt++) {
        $this->post('/login', [
            'email' => "penguji-{$attempt}@example.com",
            'password' => 'password-salah',
        ])->assertRedirect();
    }

    $this->post('/login', [
        'email' => 'penguji-11@example.com',
        'password' => 'password-salah',
    ])->assertStatus(429)
        ->assertHeader('Retry-After');
});

test('login locks an account across distributed ip addresses after repeated failures', function () {
    $user = User::factory()->create();

    for ($attempt = 1; $attempt <= 15; $attempt++) {
        $this->withServerVariables(['REMOTE_ADDR' => "198.51.100.{$attempt}"])
            ->post('/login', [
                'email' => $user->email,
                'password' => 'password-salah',
            ])->assertRedirect();
    }

    $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.99'])
        ->from('/login')
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/login')
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});
