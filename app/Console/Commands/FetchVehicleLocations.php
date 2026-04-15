<?php

namespace App\Console\Commands;

use App\Services\VehicleLocationService;
use Illuminate\Console\Command;

class FetchVehicleLocations extends Command
{

    protected $signature = 'vehicle:fetch
                            {--show-stats : Show statistics after fetch}
                            {--test : Test API connection only}';


    protected $description = 'Fetch vehicle locations API and store to database';


    public function handle(VehicleLocationService $vehicleLocationService): int
    {
        if ($this->option('test')) {
            return $this->testConnection();
        }

        $this->info('Fetching vehicle locations API');
        $this->newLine();

        // Fetch and store
        $result = $vehicleLocationService->fetchAndStoreLocations();

        if (!$result['success']) {
            $this->error($result['message']);
            return self::FAILURE;
        }


        $this->displayResults($result);

        if ($this->option('show-stats')) {
            $this->newLine();
            $this->displayStatistics($vehicleLocationService);
        }

        $this->newLine();
        $this->info('Vehicle location fetch completed successfully!');

        return self::SUCCESS;
    }

    protected function testConnection(): int
    {
        $this->info('Testing Solofleet API connection...');
        $this->newLine();

        $apiService = app(\App\Services\SolofleetApiService::class);
        $result = $apiService->testConnection();

        if ($result['success']) {
            $this->info('Connection successful!');
            $this->table(
                ['Metric', 'Value'],
                [
                    ['Status Code', $result['status_code']],
                    ['Execution Time', $result['execution_time'] . 's'],
                    ['Data Count', $result['data_count']],
                    ['Message', $result['message']],
                ]
            );
            return self::SUCCESS;
        } else {
            $this->error('Connection failed!');
            $this->error($result['message']);
            return self::FAILURE;
        }
    }

 
    protected function displayResults(array $result): void
    {
        $this->table(
            ['Metric', 'Count'],
            [
                ['Total Records', $result['total']],
                ['Stored', $result['stored']],
                ['Duplicate (Skipped)', $result['duplicate']],
                ['Failed', $result['failed']],
                ['Execution Time', $result['execution_time'] . 's'],
            ]
        );

        if ($result['stored'] > 0) {
            $this->newLine();
            $bar = $this->output->createProgressBar($result['total']);
            $bar->setFormat('verbose');
            $bar->start();
            
            for ($i = 0; $i < $result['total']; $i++) {
                $bar->advance();
            }
            
            $bar->finish();
            $this->newLine();
        }
    }

    protected function displayStatistics(VehicleLocationService $service): void
    {
        $this->info('Current Statistics:');
        $this->newLine();

        $stats = $service->getStatistics();

        $this->table(
            ['Metric', 'Value'],
            [
                ['Total Vehicles', $stats['total_vehicles']],
                ['Online (Engine On)', $stats['vehicles_online']],
                ['Offline (Engine Off)', $stats['vehicles_offline']],
                ['Latest Update', $stats['latest_update'] ? $stats['latest_update']->format('Y-m-d H:i:s') : '-'],
            ]
        );
    }
}