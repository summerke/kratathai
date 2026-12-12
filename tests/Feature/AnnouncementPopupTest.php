<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Setting;
use Carbon\CarbonImmutable;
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

    public function test_a_planned_holiday_shows_its_own_popup_with_the_day_the_restaurant_opens_again(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-20 12:00'));
        // Open Wednesday to Sunday, so after a holiday ending on Sunday 3 January it opens again on Wednesday 6 January.
        Setting::put('opening_hours', array_map(fn (int $day): array => ['day' => $day, 'is_open' => $day >= 3, 'opens' => '17:00', 'closes' => '21:00'], range(1, 7)));
        Setting::put('holidays', [['starts_on' => '2026-12-28', 'ends_on' => '2027-01-03', 'message' => null]]);
        Announcement::factory()->popup()->create(['title' => 'Handgemaakte popup']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(__('Holiday'))
            ->assertSee(__(':shop is closed from :start until and including :end.', ['shop' => 'Krata Thai', 'start' => '28 december', 'end' => '3 januari 2027']))
            ->assertSee(__('We are open again on :date.', ['date' => 'woensdag 6 januari 2027']))
            ->assertDontSee('Handgemaakte popup');
    }

    public function test_the_holiday_popup_starts_on_its_announce_date_and_ends_with_the_holiday(): void
    {
        Setting::put('holidays', [['starts_on' => '2027-01-01', 'ends_on' => '2027-02-03', 'announce_from' => '2026-12-15', 'message' => 'Fijne feestdagen!']]);

        $this->travelTo(CarbonImmutable::parse('2026-12-14 12:00'));
        $this->get(route('home'))->assertOk()->assertDontSee('popup-title', false);

        $this->travelTo(CarbonImmutable::parse('2026-12-15 12:00'));
        $this->get(route('home'))->assertOk()->assertSee('popup-title', false)->assertSee('Fijne feestdagen!');

        $this->travelTo(CarbonImmutable::parse('2027-02-04 12:00'));
        $this->get(route('home'))->assertOk()->assertDontSee('popup-title', false);
    }
}
