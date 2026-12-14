<?php

namespace Tests\Feature;

use App\Models\Dish;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Process\Pool;
use Illuminate\Support\Facades\Process;
use Tests\TestCase;

/**
 * Real concurrency: separate PHP processes check out at the same moment, each with its own database
 * connection. The data has to be committed for them to see it, hence truncation instead of transactions.
 */
class SlotConcurrencyTest extends TestCase
{
    use DatabaseTruncation;

    /**
     * The committed orders would otherwise stay in the test database and show up in later tests that use the same date.
     */
    protected function tearDown(): void
    {
        $this->truncateTablesForAllConnections();

        parent::tearDown();
    }

    public function test_simultaneous_orders_never_go_over_the_slot_maximum(): void
    {
        Setting::put('opening_hours', array_map(fn (int $day): array => ['day' => $day, 'is_open' => true, 'opens' => '10:00', 'closes' => '22:00'], range(1, 7)));
        Setting::put('pickup_slot_capacity', 3);
        $dish = Dish::factory()->create();
        $tomorrow = today()->addDay()->toDateString();
        $startAt = (string) (microtime(true) + 3);

        $results = Process::pool(function (Pool $pool) use ($dish, $tomorrow, $startAt): void {
            foreach (range(1, 8) as $guest) {
                $pool->path(base_path())
                    ->env($this->environmentForChildProcesses())
                    ->timeout(60)
                    ->command([PHP_BINARY, 'tests/Support/place-order-in-slot.php', (string) $dish->id, $tomorrow, '18:00', $startAt]);
            }
        })->start()->wait();

        $outcomes = collect($results)->map(fn ($result): string => trim($result->output()).trim($result->errorOutput()));

        $this->assertSame(3, $outcomes->filter(fn (string $outcome): bool => $outcome === 'placed')->count(), $outcomes->join(PHP_EOL));
        $this->assertSame(5, $outcomes->filter(fn (string $outcome): bool => $outcome === 'refused')->count(), $outcomes->join(PHP_EOL));
        $this->assertSame(3, Order::query()->whereDate('slot_date', $tomorrow)->where('slot_time', '18:00')->count());
    }

    /**
     * The same database and drivers as this test run (phpunit.xml), whatever the local .env says.
     *
     * @return array<string, string>
     */
    private function environmentForChildProcesses(): array
    {
        $connection = config('database.default');

        return [
            'APP_ENV' => 'testing',
            'DB_CONNECTION' => $connection,
            'DB_DATABASE' => (string) config("database.connections.{$connection}.database"),
            'CACHE_STORE' => 'array',
            'SESSION_DRIVER' => 'array',
            'QUEUE_CONNECTION' => 'sync',
            'MAIL_MAILER' => 'array',
        ];
    }
}
