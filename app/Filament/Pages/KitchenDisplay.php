<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;

/**
 * The kitchen screen on a page of its own, without the admin menu and top bar, for a screen in the kitchen.
 */
class KitchenDisplay extends KitchenScreen
{
    protected static ?string $slug = 'kitchen/display';

    protected static bool $shouldRegisterNavigation = false;

    public function getLayout(): string
    {
        return 'filament-panels::components.layout.base';
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            ...self::soundActions(),
            Action::make('fullscreen')
                ->label(__('Full screen'))
                ->icon(Heroicon::OutlinedArrowsPointingOut)
                ->color('gray')
                ->alpineClickHandler('document.fullscreenElement ? document.exitFullscreen() : document.documentElement.requestFullscreen()'),
            Action::make('back')
                ->label(__('Back to the admin'))
                ->icon(Heroicon::OutlinedArrowLeft)
                ->color('gray')
                ->url(KitchenScreen::getUrl()),
        ];
    }
}
