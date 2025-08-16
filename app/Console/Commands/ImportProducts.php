<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;

class ImportProducts extends Command
{
    // Signature for the artisan command
    protected $signature = 'products:import {file}';
    protected $description = 'Import products from a CSV file into the database';

    public function handle()
    {
        $filePath = $this->argument('file');

        // If file does not exist
        if (!file_exists($filePath)) {
            $this->error("File not found: {$filePath}");
            return Command::FAILURE;
        }

        // Open and read CSV
        if (($handle = fopen($filePath, 'r')) !== false) {
            $header = fgetcsv($handle, 1000, ','); // Skip header row

            $count = 0;
            while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                Product::create([
                    'name'     => $data[0],
                    'sku'      => $data[1],
                    'quantity' => $data[2],
                    'price'    => $data[3],
                ]);
                $count++;
            }
            fclose($handle);

            $this->info("Successfully imported {$count} products.");
        }

        return Command::SUCCESS;
    }
}
