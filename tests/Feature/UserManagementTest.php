<?php

namespace Tests\Feature;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['name' => 'Owner']);
        $this->admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($this->admin);
    }

    public function test_the_list_shows_accounts_with_their_number_of_orders(): void
    {
        $customer = User::factory()->create(['name' => 'Wanida Jansen']);
        Order::factory()->count(2)->for($customer)->create();

        Livewire::test(ListUsers::class)
            ->assertCanSeeTableRecords([$customer, $this->admin])
            ->assertTableColumnStateSet('orders_count', 2, $customer);
    }

    public function test_an_admin_creates_an_account_with_a_password(): void
    {
        Livewire::test(CreateUser::class)
            ->fillForm(['name' => 'Test Klant', 'email' => 'test@example.com', 'password' => 'een-lang-wachtwoord', 'is_admin' => false])
            ->call('create')
            ->assertHasNoFormErrors();

        $user = User::query()->where('email', 'test@example.com')->sole();
        $this->assertTrue(Hash::check('een-lang-wachtwoord', $user->password));
        $this->assertFalse($user->is_admin);
    }

    public function test_an_admin_can_make_someone_admin_and_an_empty_password_keeps_the_old_one(): void
    {
        $customer = User::factory()->create(['password' => 'oud-wachtwoord-123']);

        Livewire::test(EditUser::class, ['record' => $customer->getRouteKey()])
            ->fillForm(['name' => 'Nieuwe naam', 'password' => '', 'is_admin' => true])
            ->call('save')
            ->assertHasNoFormErrors();

        $customer->refresh();
        $this->assertSame('Nieuwe naam', $customer->name);
        $this->assertTrue($customer->is_admin);
        $this->assertTrue(Hash::check('oud-wachtwoord-123', $customer->password));
    }

    public function test_an_admin_can_not_take_away_their_own_access(): void
    {
        Livewire::test(EditUser::class, ['record' => $this->admin->getRouteKey()])
            ->fillForm(['is_admin' => false])
            ->call('save')
            ->assertActionHidden('delete');

        $this->assertTrue($this->admin->refresh()->is_admin);
    }
}
