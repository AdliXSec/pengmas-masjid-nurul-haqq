<?php

use Illuminate\Support\Facades\Artisan;

test('deploy webhook returns 404 for non-POST requests to stay hidden', function () {
    config(['app.deploy_token' => 'token-deploy-rahasia-panjang']);

    $this->get('/_deploy-hook')->assertNotFound();
    $this->get('/_deploy-hook', ['X-Deploy-Token' => 'token-deploy-rahasia-panjang'])->assertNotFound();
});

test('deploy webhook returns 404 when DEPLOY_TOKEN is not configured', function () {
    config(['app.deploy_token' => null]);

    $this->postJson('/_deploy-hook', [], ['X-Deploy-Token' => 'token-apa-saja'])
        ->assertNotFound();
});

test('deploy webhook returns 404 when header token is missing or invalid', function () {
    config(['app.deploy_token' => 'token-deploy-rahasia-panjang']);

    $this->postJson('/_deploy-hook')
        ->assertNotFound();

    $this->postJson('/_deploy-hook', [], ['X-Deploy-Token' => 'token-salah'])
        ->assertNotFound();
});

test('deploy webhook clears cache and runs migrations with valid token', function () {
    config(['app.deploy_token' => 'token-deploy-rahasia-panjang']);

    Artisan::shouldReceive('call')
        ->once()
        ->with('optimize:clear')
        ->andReturn(0);

    Artisan::shouldReceive('call')
        ->once()
        ->with('migrate', ['--force' => true])
        ->andReturn(0);

    Artisan::shouldReceive('output')
        ->once()
        ->andReturn('Nothing to migrate.');

    $this->postJson('/_deploy-hook', [], ['X-Deploy-Token' => 'token-deploy-rahasia-panjang'])
        ->assertOk()
        ->assertJson([
            'ok' => true,
            'cache_cleared' => true,
            'migrate' => 'Nothing to migrate.',
        ]);
});
