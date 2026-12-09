<?php

namespace App\Console\Commands;

use App\Services\PushService;
use Illuminate\Console\Command;

class PushSend extends Command
{
    protected $signature = 'push:send {file}';
    protected $description = 'Kirim push notification dari file payload JSON (internal)';

    public function handle(): int
    {
        $file = $this->argument('file');
        if (! is_file($file)) {
            return self::FAILURE;
        }
        $data = json_decode(file_get_contents($file), true);
        @unlink($file);
        if ($data) {
            PushService::deliver($data);
        }
        return self::SUCCESS;
    }
}
