<?php

namespace Tests\Feature;

use Database\Seeders\MasterDataSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class MasterDataSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_master_data_is_not_duplicated_when_the_seeder_runs_repeatedly(): void
    {
        $this->seed(MasterDataSeeder::class);
        $this->seed(MasterDataSeeder::class);

        $this->assertDatabaseCount('account_types', 4);
        $this->assertDatabaseCount('transaction_types', 3);
    }
}
