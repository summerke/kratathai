<?php

namespace Tests\Feature;

use App\Models\Announcement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnnouncementPopupTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_popup_opens_as_a_dialog_and_not_as_a_banner(): void
    {
        Announcement::factory()->popup()->create([
            'title' => 'Vakantie',
            'body' => 'Wij zijn weer open op 4 februari.',
        ]);
        Announcement::factory()->create(['title' => 'Nu ook online bestellen']);

        $html = $this->get(route('home'))->assertOk()->getContent();

        $dialog = str($html)->after('aria-labelledby="popup-title"')->before('</h2>');
        $this->assertStringContainsString('Vakantie', $dialog);
        $this->assertStringContainsString('Wij zijn weer open op 4 februari.', $html);
        $this->assertStringContainsString('Nu ook online bestellen', $html);
        $this->assertSame(1, substr_count($html, 'Vakantie'));
    }

    public function test_only_the_first_visible_popup_is_shown(): void
    {
        Announcement::factory()->popup()->create(['title' => 'Tweede popup', 'sort_order' => 2]);
        Announcement::factory()->popup()->create(['title' => 'Eerste popup', 'sort_order' => 1]);

        $this->get(route('menu-card'))
            ->assertOk()
            ->assertSee('Eerste popup')
            ->assertDontSee('Tweede popup');
    }

    public function test_inactive_and_expired_popups_are_not_shown(): void
    {
        Announcement::factory()->popup()->create(['title' => 'Uitgezet', 'is_active' => false]);
        Announcement::factory()->popup()->create(['title' => 'Verlopen', 'ends_at' => now()->subMinute()]);
        Announcement::factory()->popup()->create(['title' => 'Nog niet', 'starts_at' => now()->addDay()]);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('popup-title', false)
            ->assertDontSee('Uitgezet')
            ->assertDontSee('Verlopen')
            ->assertDontSee('Nog niet');
    }
}
