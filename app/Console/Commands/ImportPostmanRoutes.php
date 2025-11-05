<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ImportPostmanRoutes extends Command
{
    protected $signature = 'routes:import-postman';
    protected $description = 'Postman collection dosyasındaki API route’larını routes/api.php dosyasına ekler.';

    public function handle()
    {
        $path = storage_path('app/postman/api_collection.json');

        if (!file_exists($path)) {
            $this->error("Postman collection dosyası bulunamadı: $path");
            return Command::FAILURE;
        }

        $json = json_decode(file_get_contents($path), true);
        if (!isset($json['item'])) {
            $this->error("Geçersiz Postman collection formatı.");
            return Command::FAILURE;
        }

        $routes = [];

        foreach ($json['item'] as $item) {
            if (!isset($item['request'])) continue;

            $name = $item['name'] ?? 'Unnamed';
            $method = strtolower($item['request']['method'] ?? 'get');
            $urlRaw = $item['request']['url']['raw'] ?? '/';
            $urlPath = parse_url($urlRaw, PHP_URL_PATH);
            $url = trim($urlPath, '/');

            $route = "Route::" . $method . "('/$url', [App\\Http\\Controllers\\ApiController::class, 'handle'])->name('auto." . $url . "'); // $name";

            $routes[] = $route;
        }

        // Dosyaya ekle
        file_put_contents(base_path('routes/api.php'), "\n\n// === AUTO IMPORTED FROM POSTMAN ===\n" . implode("\n", $routes) . "\n", FILE_APPEND);

        $this->info(count($routes) . " adet route başarıyla eklendi!");
        return Command::SUCCESS;
    }
}
