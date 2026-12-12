<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Webhook pasca-deploy untuk shared hosting tanpa SSH (dipanggil dari GitHub Actions).
 *
 * Hanya menjalankan perintah yang di-hardcode (optimize:clear + migrate --force)
 * dan wajib menyertakan header X-Deploy-Token yang cocok dengan DEPLOY_TOKEN di .env.
 * Bila token kosong atau salah, dijawab 404 agar keberadaan endpoint tidak terlihat.
 */
class DeployWebhookController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        abort_unless($request->isMethod('post'), 404);

        $expected = (string) config('app.deploy_token');
        $provided = (string) $request->header('X-Deploy-Token', '');

        abort_if($expected === '' || $provided === '' || ! hash_equals($expected, $provided), 404);

        try {
            Artisan::call('optimize:clear');
            Artisan::call('migrate', ['--force' => true]);
            $migrateOutput = trim(Artisan::output());
        } catch (Throwable $exception) {
            Log::error('Deploy webhook gagal dijalankan.', [
                'message' => $exception->getMessage(),
            ]);

            return response()->json([
                'ok' => false,
                'message' => 'Deploy hook gagal dijalankan. Periksa storage/logs/laravel.log di server.',
            ], 500);
        }

        return response()->json([
            'ok' => true,
            'cache_cleared' => true,
            'migrate' => $migrateOutput,
        ]);
    }
}
