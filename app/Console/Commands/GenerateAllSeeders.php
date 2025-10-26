<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class GenerateAllSeeders extends Command
{
    protected $signature = 'db:generate-seeders';

    protected $description = 'Generate Laravel seeder files for all database tables (no Doctrine required)';

    public function handle()
    {
        $dbName = env('DB_DATABASE');
        $tables = DB::select('SHOW TABLES');
        $key = "Tables_in_{$dbName}";

        foreach ($tables as $table) {
            $tableName = $table->$key;
            $this->createSeederForTable($tableName);
        }

        $this->info('🎉 All seeders generated successfully!');
    }

    private function createSeederForTable($table)
    {
        $rows = DB::table($table)->get();

        if ($rows->isEmpty()) {
            $this->warn("⚠️ Skipping {$table} (no data)");

            return;
        }

        $export = var_export($rows->map(fn ($r) => (array) $r)->toArray(), true);

        $className = ucfirst(\Illuminate\Support\Str::camel($table)).'TableSeeder';
        $filePath = database_path("seeders/{$className}.php");

        $content = <<<PHP
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class {$className} extends Seeder
{
    public function run()
    {
        DB::table('{$table}')->insert({$export});
    }
}
PHP;

        File::put($filePath, $content);
        $this->info("✅ Seeder created: {$filePath}");
    }
}
