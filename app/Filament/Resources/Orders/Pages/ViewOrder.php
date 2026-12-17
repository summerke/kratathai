<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Enums\OrderStatus;
use App\Exceptions\ShopException;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use App\Services\OrderFulfilment;
use Closure;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Throwable;

/**
 * @property Order $record
 */
class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    public function getTitle(): string
    {
        return __('Order :number', ['number' => $this->record->number]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('advance')
                ->label(fn (): string => __('Mark as ":status"', ['status' => $this->record->status->next($this->record->fulfilment_type)?->getLabel()]))
                ->icon('heroicon-o-arrow-right-circle')
                ->color('success')
                ->visible(fn (): bool => $this->record->isConfirmed() && $this->record->status->next($this->record->fulfilment_type) !== null)
                ->action(fn (OrderFulfilment $fulfilment) => $this->run(fn () => $fulfilment->advance($this->record), __('Status updated'))),
            ActionGroup::make([
                Action::make('notes')
                    ->label(__('Internal notes'))
                    ->icon('heroicon-o-pencil-square')
                    ->fillForm(fn (): array => ['internal_notes' => $this->record->internal_notes])
                    ->schema([Textarea::make('internal_notes')->label(__('Internal notes'))->rows(4)])
                    ->action(fn (array $data) => $this->record->update($data)),
                Action::make('cancel')
                    ->label(__('Cancel order'))
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (): bool => $this->record->status !== OrderStatus::Cancelled)
                    ->requiresConfirmation()
                    ->modalDescription(__('The time slot becomes available again.'))
                    ->schema([
                        Toggle::make('refund')
                            ->label(fn (): string => __('Refund the payment via :provider', ['provider' => $this->record->paymentProvider()?->getLabel() ?? 'Mollie']))
                            ->visible(fn (): bool => $this->record->isPaid())
                            ->default(true),
                        Textarea::make('reason')
                            ->label(__('Reason'))
                            ->helperText(__('Optional. The guest reads it in the cancellation mail.'))
                            ->placeholder(__('e.g. We have run out of an ingredient for this dish.'))
                            ->maxLength(500)
                            ->rows(2),
                        Toggle::make('notify_customer')
                            ->label(__('Email the guest'))
                            ->visible(fn (): bool => $this->record->isConfirmed())
                            ->default(true),
                    ])
                    ->action(fn (array $data, OrderFulfilment $fulfilment) => $this->run(
                        fn () => $fulfilment->cancel($this->record, (bool) ($data['refund'] ?? false), (bool) ($data['notify_customer'] ?? false), $data['reason'] ?? null),
                        __('Order cancelled'),
                    )),
            ]),
        ];
    }

    private function run(Closure $change, string $successMessage): void
    {
        try {
            $change();
        } catch (ShopException $exception) {
            Notification::make()->title($exception->getMessage())->danger()->send();

            return;
        } catch (Throwable $exception) {
            report($exception);
            Notification::make()->title(__('Something went wrong'))->body(__('Nothing was changed. The error has been logged.'))->danger()->send();

            return;
        }

        $this->record->refresh();
        Notification::make()->title($successMessage)->success()->send();
    }
}
