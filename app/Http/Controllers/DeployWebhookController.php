<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DeployWebhookController extends Controller
{
    /**
     * Menerima GitHub Webhook push event dan menjalankan deploy.sh di background.
     * Validasi menggunakan HMAC-SHA256 dengan DEPLOY_WEBHOOK_SECRET dari .env.
     */
    public function handle(Request $request): Response
    {
        $secret = config('app.deploy_webhook_secret');
        $signature = $request->header('X-Hub-Signature-256');

        if (! $this->isValidSignature($request->getContent(), $secret, $signature)) {
            abort(403, 'Invalid webhook signature.');
        }

        $payload = $request->json()->all();
        $ref = $payload['ref'] ?? '';

        // Hanya jalankan deploy untuk push ke branch main
        if ($ref !== 'refs/heads/main') {
            return response('Ignored: not main branch.', 200);
        }

        // Jalankan deploy script di background agar response langsung dikembalikan
        $logPath = storage_path('logs/deploy.log');
        $deployScript = base_path('deploy/deploy.sh');

        exec("bash {$deployScript} >> {$logPath} 2>&1 &");

        return response('Deployment triggered.', 200);
    }

    /**
     * Tampilkan log deploy terakhir (dilindungi secret query param).
     */
    public function status(Request $request): Response
    {
        $secret = config('app.deploy_webhook_secret');

        if ($request->query('secret') !== $secret) {
            abort(403);
        }

        $logPath = storage_path('logs/deploy.log');
        $log = file_exists($logPath)
            ? shell_exec("tail -n 100 {$logPath}")
            : 'Log belum tersedia.';

        return response("<pre>{$log}</pre>", 200, ['Content-Type' => 'text/html']);
    }

    private function isValidSignature(string $payload, ?string $secret, ?string $signature): bool
    {
        if (empty($secret) || empty($signature)) {
            return false;
        }

        $expected = 'sha256='.hash_hmac('sha256', $payload, $secret);

        return hash_equals($expected, $signature);
    }
}
