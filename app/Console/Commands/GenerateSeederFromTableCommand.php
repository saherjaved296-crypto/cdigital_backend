<?php

namespace App\Console\Commands;

use Illuminate\Support\Str;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class GenerateSeederFromTableCommand extends Command
{
    protected $signature = 'make:seeder-from-table {table}';
    protected $description
     = 'Generate a seeder from a specific table and populate it with existing data';

    public function handle()
    {
        $table = $this->argument('table');
        $data = DB::table($table)->get();
        
        if ($data->isEmpty()) {
            $this->error("The table {$table} is empty or does not exist.");
            return;
        }
        
        $seederName = Str::studly($table) . 'Seeder';
        $seederPath = database_path("seeders/{$seederName}.php");
        
        $seederContent = $this->buildNewSeederContent($table, $data, $seederName);
        
        File::put($seederPath, $seederContent);
        
        $this->info("Seeder created successfully: {$seederPath}");
    }
    
    private function buildNewSeederContent($table, $data, $seederName)
    {
        $dataArray = $data->map(function ($item) {
            return (array) $item;
        })->toArray();

        $formattedData = var_export($dataArray, true);

        // Fix formatting for proper PHP array syntax
        $formattedData = preg_replace("/^(\s*)(\d+\s*=>\s*)/m", '$1', $formattedData);
        $formattedData = str_replace("array (", "[", $formattedData);
        $formattedData = str_replace(")", "]", $formattedData);

        $content = "<?php\n\nnamespace Database\Seeders;\n\nuse Illuminate\Database\Seeder;\nuse Illuminate\Support\Facades\DB;\n\n";
        $content .= "class " . $seederName . " extends Seeder\n";
        $content .= "{\n";
        $content .= "    public function run()\n";
        $content .= "    {\n";
        $content .= "        DB::table('{$table}')->insert(\n";
        $content .= "            " . $formattedData . "\n";
        $content .= "        );\n";
        $content .= "    }\n";
        $content .= "}\n";

        return $content;
    }

    private function buildSeederContent($table, $data,$seederName)
    {
        // Customize this based on your table structure
        $content = "<?php\n\nuse Illuminate\Database\Seeder;\n\n";
        $content .= "\nuse Illuminate\Support\Facades\DB;\n";
        $content .= "class " . $seederName . "Seeder extends Seeder\n";
        $content .= "{\n";
        $content .= "    public function run()\n";
        $content .= "    {\n";
        $content .= "        DB::table('{$table}')->insert(\n";
        $content .= "            " . var_export($data, true) . "\n";
        $content .= "        );\n";
        $content .= "    }\n";
        $content .= "}\n";
        return $content;
    }
}
