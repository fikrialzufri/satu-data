<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class DatabaseBackupController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:superadmin');
    }

    /**
     * Create a database dump and download it immediately.
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function download()
    {
        $connectionName = config('database.default');
        $connection = config('database.connections.' . $connectionName, []);

        if (!in_array($connection['driver'] ?? null, ['mysql', 'pgsql'], true)) {
            abort(500, 'Backup database saat ini hanya mendukung MySQL dan PostgreSQL.');
        }

        $tempPath = tempnam(storage_path('app'), 'database-backup-');

        if ($tempPath === false) {
            abort(500, 'File sementara untuk backup tidak dapat dibuat.');
        }

        try {
            $this->runDump($connection, $tempPath);

            $filename = sprintf(
                '%s_%s.sql',
                Str::slug(config('app.name', 'database')) ?: 'database',
                now()->format('Ymd_His')
            );

            return response()->download($tempPath, $filename, [
                'Content-Type' => 'application/sql',
            ])->deleteFileAfterSend(true);
        } catch (Throwable $exception) {
            if (is_file($tempPath)) {
                @unlink($tempPath);
            }

            Log::error('Database backup gagal.', [
                'connection' => $connectionName,
                'message' => $exception->getMessage(),
            ]);

            abort(500, 'Backup database gagal dibuat. Periksa konfigurasi dump command dan koneksi database.');
        }
    }

    /**
     * Run the database-specific dump command without passing credentials through a shell command string.
     *
     * @param array<string, mixed> $connection
     * @param string $outputPath
     * @return void
     */
    private function runDump(array $connection, string $outputPath): void
    {
        $driver = $connection['driver'] ?? null;
        $environmentKey = null;

        if ($driver === 'mysql') {
            $command = [
                config('backup.mysqldump_path', 'mysqldump'),
                '--host=' . ($connection['host'] ?? '127.0.0.1'),
                '--port=' . ($connection['port'] ?? 3306),
                '--user=' . ($connection['username'] ?? ''),
                '--default-character-set=utf8mb4',
                '--single-transaction',
                '--quick',
                '--no-tablespaces',
                '--routines',
                '--triggers',
                '--events',
                '--hex-blob',
                $connection['database'] ?? '',
            ];
            $environmentKey = 'MYSQL_PWD';
        } elseif ($driver === 'pgsql') {
            $command = [
                config('backup.pg_dump_path', 'pg_dump'),
                '--host=' . ($connection['host'] ?? '127.0.0.1'),
                '--port=' . ($connection['port'] ?? 5432),
                '--username=' . ($connection['username'] ?? ''),
                '--format=plain',
                '--no-owner',
                '--no-privileges',
                $connection['database'] ?? '',
            ];
            $environmentKey = 'PGPASSWORD';
        } else {
            throw new RuntimeException('Driver database tidak didukung.');
        }

        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['file', $outputPath, 'wb'],
            2 => ['pipe', 'w'],
        ];

        $environment = getenv();
        if (!is_array($environment)) {
            $environment = [];
        }
        $environment[$environmentKey] = (string) ($connection['password'] ?? '');

        $process = proc_open($command, $descriptors, $pipes, base_path(), $environment, [
            'bypass_shell' => true,
        ]);

        if (!is_resource($process)) {
            throw new RuntimeException('Proses database dump tidak dapat dijalankan.');
        }

        fclose($pipes[0]);
        $errorOutput = stream_get_contents($pipes[2]);
        fclose($pipes[2]);
        $exitCode = proc_close($process);

        if ($exitCode !== 0) {
            throw new RuntimeException(trim($errorOutput ?: 'Database dump mengembalikan error.'));
        }

        if (!is_file($outputPath) || filesize($outputPath) === 0) {
            throw new RuntimeException('File hasil backup kosong.');
        }
    }
}
