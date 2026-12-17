<?php

namespace App\Filament\Pages;

use App\Enums\FulfilmentType;
use App\Enums\PaymentProvider;
use App\Mail\TestMail;
use App\Services\MailLogger;
use App\Services\ShopSettings;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Throwable;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class ShopSettingsPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?int $navigationSort = 90;

    protected static ?string $slug = 'settings';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return __('Restaurant');
    }

    public static function getNavigationLabel(): string
    {
        return __('Settings');
    }

    public function getTitle(): string
    {
        return __('Settings');
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('sendTestMail')
                ->label(__('Send test mail'))
                ->icon(Heroicon::OutlinedEnvelope)
                ->color('gray')
                ->modalDescription(fn (): string => in_array(config('mail.default'), ['log', 'array'], true)
                    ? __('Mail is set to ":mailer" now, so the test mail is only written to the log and does not leave the server.', ['mailer' => config('mail.default')])
                    : __('Sent from :address right away, so you see at once whether the mail server works.', ['address' => config('mail.from.address')]))
                ->schema([
                    TextInput::make('email')->label(__('Send to'))->email()->required()->default(fn (): ?string => auth()->user()?->email),
                ])
                ->modalSubmitActionLabel(__('Send'))
                ->action(function (array $data): void {
                    try {
                        Mail::to($data['email'])->send(new TestMail);
                    } catch (Throwable $exception) {
                        report($exception);
                        app(MailLogger::class)->logFailed((new TestMail)->to($data['email']), $exception);
                        Notification::make()->title(__('The test mail could not be sent'))->body($exception->getMessage())->danger()->persistent()->send();

                        return;
                    }

                    Notification::make()->title(__('Test mail sent to :email', ['email' => $data['email']]))->success()->send();
                }),
        ];
    }

    public function mount(ShopSettings $settings): void
    {
        $this->form->fill($settings->all());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make(__('Holidays'))
                    ->description(__('During a holiday the kitchen is closed and every page shows a notice. Plan them ahead: each one starts and ends by itself.'))
                    ->icon(Heroicon::OutlinedSun)
                    ->schema([
                        Repeater::make('holidays')
                            ->hiddenLabel()
                            ->defaultItems(0)
                            ->reorderable(false)
                            ->collapsible()
                            ->columns(2)
                            ->addActionLabel(__('Add holiday'))
                            ->itemLabel(fn (array $state): ?string => filled($state['starts_on'] ?? null) && filled($state['ends_on'] ?? null)
                                ? Carbon::parse($state['starts_on'])->translatedFormat('j F Y').' – '.Carbon::parse($state['ends_on'])->translatedFormat('j F Y')
                                : null)
                            ->schema([
                                DatePicker::make('starts_on')->label(__('From and including'))->required(),
                                DatePicker::make('ends_on')->label(__('Until and including'))->required()->afterOrEqual('starts_on'),
                                DatePicker::make('announce_from')
                                    ->label(__('Show the popup from'))
                                    ->helperText(__('Visitors see a popup with the dates and the day you open again. Leave empty for :days days before.', ['days' => ShopSettings::HOLIDAY_POPUP_DAYS_BEFORE]))
                                    ->beforeOrEqual('starts_on'),
                                Textarea::make('message')
                                    ->label(__('Message'))
                                    ->placeholder(__('e.g. We are closed until 14 August.'))
                                    ->helperText(__('Shown in the bar during the holiday and in the popup. Leave empty for "We are closed until …".'))
                                    ->rows(2)
                                    ->columnSpanFull(),
                            ]),
                        Toggle::make('holiday_accepts_orders')
                            ->label(__('Accept orders for after the holiday'))
                            ->helperText(__('Off: during a holiday guests cannot order at all.')),
                    ]),
                Section::make(__('Opening hours'))
                    ->description(__('Shown on the website. Time slots follow these hours, unless you set separate kitchen hours. Single dates: Exception days.'))
                    ->icon(Heroicon::OutlinedClock)
                    ->collapsible()
                    ->schema([
                        Toggle::make('show_opening_hours')->label(__('Show opening hours on the website')),
                        self::weekSchedule('opening_hours'),
                    ]),
                Section::make(__('Kitchen hours'))
                    ->description(__('Optional: other hours for ordering than the opening hours of the restaurant.'))
                    ->icon(Heroicon::OutlinedFire)
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        Toggle::make('kitchen_hours_enabled')->label(__('Use separate kitchen hours'))->live(),
                        self::weekSchedule('kitchen_hours')->visible(fn (Get $get): bool => (bool) $get('kitchen_hours_enabled')),
                    ]),
                Section::make(__('Time slots and capacity'))
                    ->icon(Heroicon::OutlinedQueueList)
                    ->schema([
                        Tabs::make('fulfilment')
                            ->tabs([
                                Tab::make(__('Pickup'))
                                    ->icon(Heroicon::OutlinedShoppingBag)
                                    ->columns(2)
                                    ->schema([
                                        Toggle::make('pickup_enabled')->label(__('Guests can order for pickup'))->columnSpanFull(),
                                        Toggle::make('pickup_cash_enabled')->label(__('Guests can pay in cash on pickup'))->helperText(__('The kitchen screen shows the amount to collect.')),
                                        Toggle::make('pickup_card_enabled')->label(__('Guests can pay by card on pickup')),
                                        TextInput::make('pickup_slot_minutes')->label(__('Pickup slot length'))->suffix(__('min'))->numeric()->integer()->minValue(5)->maxValue(120)->required(),
                                        TextInput::make('pickup_slot_capacity')->label(__('Maximum per pickup slot'))->helperText(__('Orders per slot, unless a weekday below says otherwise.'))->numeric()->integer()->minValue(0)->required(),
                                        TextInput::make('preparation_minutes')->label(__('Order pickup at least'))->helperText(__('Minutes before the slot starts. After that the slot can no longer be chosen.'))->suffix(__('min before'))->numeric()->integer()->minValue(0)->maxValue(1440)->required(),
                                        TimePicker::make('pickup_same_day_order_deadline')->label(__('Order for today until'))->helperText(__('Up to and including this time guests can order for pickup today, also for a later time. Leave empty for no deadline.'))->seconds(false),
                                        TextInput::make('last_slot_before_closing_minutes')->label(__('Last pickup time'))->helperText(__('e.g. 15: closing at 22:00 makes 21:45 the last time.'))->suffix(__('min before closing'))->numeric()->integer()->minValue(0)->required(),
                                        self::capacityPerWeekday(FulfilmentType::Pickup),
                                    ]),
                                Tab::make(__('Delivery'))
                                    ->icon(Heroicon::OutlinedTruck)
                                    ->columns(2)
                                    ->schema([
                                        Toggle::make('delivery_enabled')->label(__('Guests can order for delivery'))->helperText(__('Areas, minimum order and costs: Delivery zones.')),
                                        Toggle::make('delivery_card_enabled')->label(__('Guests can pay by card on delivery'))->helperText(__('Paying in cash is not possible for delivery.')),
                                        TextInput::make('delivery_slot_minutes')->label(__('Delivery moment length'))->suffix(__('min'))->numeric()->integer()->minValue(5)->maxValue(180)->required(),
                                        TextInput::make('delivery_slot_capacity')->label(__('Maximum per delivery moment'))->helperText(__('Per ride of the driver, unless a weekday below says otherwise.'))->numeric()->integer()->minValue(0)->required(),
                                        TextInput::make('delivery_preparation_minutes')->label(__('Order delivery at least'))->helperText(__('Minutes before the delivery moment. After that it can no longer be chosen.'))->suffix(__('min before'))->numeric()->integer()->minValue(0)->maxValue(1440)->required(),
                                        TimePicker::make('delivery_same_day_order_deadline')->label(__('Order for today until'))->helperText(__('Up to and including this time guests can order for delivery today, also for a later moment. Leave empty for no deadline.'))->seconds(false),
                                        TextInput::make('delivery_last_slot_before_closing_minutes')->label(__('Last delivery moment'))->helperText(__('e.g. 30: closing at 22:00 makes 21:30 the last moment.'))->suffix(__('min before closing'))->numeric()->integer()->minValue(0)->required(),
                                        self::capacityPerWeekday(FulfilmentType::Delivery),
                                    ]),
                            ]),
                        Grid::make(2)->schema([
                            TextInput::make('order_days_ahead')->label(__('Order ahead'))->helperText(__('0 = today only, 2 = today and the next two days.'))->suffix(__('days'))->numeric()->integer()->minValue(0)->maxValue(14)->required(),
                            TextInput::make('payment_hold_minutes')->label(__('Hold a place while paying'))->helperText(__('An unpaid order gives its place back after this time.'))->suffix(__('min'))->numeric()->integer()->minValue(5)->maxValue(120)->required(),
                            Toggle::make('capacity_in_points')
                                ->label(__('Count capacity in kitchen points'))
                                ->helperText(__('Off: every order counts as 1. On: an order counts the kitchen points of its dishes, so a large order takes more room.'))
                                ->columnSpanFull(),
                        ]),
                    ]),
                Section::make(__('Table reservations'))
                    ->icon(Heroicon::OutlinedCalendarDays)
                    ->columns(2)
                    ->schema([
                        Toggle::make('reservations_need_confirmation')
                            ->label(__('Confirm reservations first'))
                            ->helperText(__('On: a new reservation waits for your confirmation. You confirm or decline it from the email or under Reservations, and the guest gets an email either way.'))
                            ->columnSpanFull(),
                        Toggle::make('reservations_enabled')
                            ->label(__('Guests can reserve a table online'))
                            ->helperText(__('Reservations follow the opening hours and holiday mode.'))
                            ->columnSpanFull(),
                        TextInput::make('reservation_slot_minutes')->label(__('Arrival times every'))->suffix(__('min'))->numeric()->integer()->minValue(15)->maxValue(120)->required(),
                        TextInput::make('reservation_guests_per_slot')->label(__('Maximum guests per arrival time'))->helperText(__('All reservations at that time together.'))->numeric()->integer()->minValue(0)->required(),
                        TextInput::make('reservation_max_party_size')->label(__('Largest group online'))->helperText(__('Larger groups are asked to call.'))->suffix(__('persons'))->numeric()->integer()->minValue(1)->maxValue(100)->required(),
                        TextInput::make('reservation_last_before_closing_minutes')->label(__('Last arrival before closing'))->suffix(__('min'))->numeric()->integer()->minValue(0)->maxValue(600)->required(),
                        TextInput::make('reservation_min_notice_minutes')->label(__('Reserve at least'))->suffix(__('min before'))->numeric()->integer()->minValue(0)->maxValue(2880)->required(),
                        TextInput::make('reservation_days_ahead')->label(__('Reserve ahead'))->suffix(__('days'))->numeric()->integer()->minValue(0)->maxValue(365)->required(),
                    ]),
                Section::make(__('Payment'))
                    ->icon(Heroicon::OutlinedBanknotes)
                    ->description(__('Paying in cash or by card on pickup or delivery: see the Pickup and Delivery tabs above.'))
                    ->schema([
                        Toggle::make('online_payment_enabled')
                            ->label(__('Guests can pay online'))
                            ->helperText(fn (ShopSettings $settings): string => match (true) {
                                $settings->paymentProviderIsSetUp() => __('With iDEAL, cards and more, through :provider.', ['provider' => $settings->paymentProvider()->getLabel()]),
                                $settings->paymentProvider() === PaymentProvider::PayNl => __('Only offered once the Pay.nl codes and token are saved below.'),
                                default => __('Only offered once a Mollie API key is saved below.'),
                            }),
                        Select::make('payment_provider')
                            ->label(__('Payment provider'))
                            ->helperText(__('For new payments; payments already started stay with their provider.'))
                            ->options(PaymentProvider::class)
                            ->selectablePlaceholder(false)
                            ->required()
                            ->live(),
                        TextInput::make('new_mollie_api_key')
                            ->label(__('Mollie API key'))
                            ->password()
                            ->revealable()
                            ->autocomplete('off')
                            ->placeholder(fn (ShopSettings $settings): string => $settings->hasStoredMollieApiKey() ? __('A key is saved. Fill in a new one to replace it.') : 'live_…')
                            ->helperText(__('In your Mollie dashboard under Developers → API keys. Use a test_ key to try it out first.'))
                            ->regex('/^(live|test)_[A-Za-z0-9]{20,}$/')
                            ->validationMessages(['regex' => __('A Mollie API key starts with live_ or test_.')]),
                        Toggle::make('forget_mollie_api_key')
                            ->label(__('Remove the saved key'))
                            ->visible(fn (ShopSettings $settings): bool => $settings->hasStoredMollieApiKey()),
                        TextInput::make('paynl_at_code')
                            ->label(__('Pay.nl AT code'))
                            ->placeholder('AT-0000-0000')
                            ->regex('/^AT-\d{4}-\d{4}$/')
                            ->visible(self::isPayNlChosen(...)),
                        TextInput::make('paynl_service_id')
                            ->label(__('Pay.nl service code'))
                            ->placeholder('SL-0000-0000')
                            ->regex('/^SL-\d{4}-\d{4}$/')
                            ->visible(self::isPayNlChosen(...)),
                        TextInput::make('new_paynl_api_token')
                            ->label(__('Pay.nl API token'))
                            ->password()
                            ->revealable()
                            ->autocomplete('off')
                            ->placeholder(fn (ShopSettings $settings): ?string => $settings->hasStoredPayNlApiToken() ? __('A key is saved. Fill in a new one to replace it.') : null)
                            ->visible(self::isPayNlChosen(...)),
                        Toggle::make('forget_paynl_api_token')
                            ->label(__('Remove the saved token'))
                            ->visible(fn (Get $get, ShopSettings $settings): bool => self::isPayNlChosen($get) && $settings->hasStoredPayNlApiToken()),
                        Toggle::make('paynl_test_mode')
                            ->label(__('Pay.nl test mode'))
                            ->helperText(__('No real money moves while this is on.'))
                            ->visible(self::isPayNlChosen(...)),
                        Toggle::make('tips_enabled')
                            ->label(__('Guests can add a tip'))
                            ->helperText(__('Off: no tip question at checkout. On: guests choose an amount; "No tip" is the default.')),
                    ]),
                Section::make(__('General'))
                    ->columns(2)
                    ->schema([
                        TextInput::make('shop_name')->label(__('Restaurant name'))->required(),
                        TextInput::make('shop_tagline')->label(__('Tagline')),
                        Textarea::make('menu_card_intro')->label(__('Text above the menu card'))->helperText(__('e.g. that the prices apply to pickup only.'))->rows(2)->columnSpanFull(),
                        Textarea::make('address')->label(__('Address'))->helperText(__('Shown for pickup and in the mails.'))->rows(2),
                        TextInput::make('contact_email')->label(__('Contact email'))->email(),
                        TextInput::make('contact_phone')->label(__('Contact phone'))->tel(),
                        Toggle::make('show_order_status')
                            ->label(__('Guests see the status of their order'))
                            ->helperText(__('Off: guests see their order and time, but not whether it is in the kitchen or ready.'))
                            ->columnSpanFull(),
                        TextInput::make('order_notification_email')
                            ->label(__('Send new orders to'))
                            ->helperText(__('Defaults to the contact email.'))
                            ->email(),
                    ]),
            ]);
    }

    /**
     * Optional maximum per weekday, e.g. more orders on Saturday when more staff is working.
     * An empty field keeps the general maximum.
     */
    private static function capacityPerWeekday(FulfilmentType $type): Fieldset
    {
        $general = $type === FulfilmentType::Pickup ? 'pickup_slot_capacity' : 'delivery_slot_capacity';

        return Fieldset::make(__('Maximum per weekday'))
            ->columns(['default' => 2, 'sm' => 4, 'xl' => 7])
            ->schema(array_map(
                fn (int $day): TextInput => TextInput::make("{$type->value}_slot_capacity_by_weekday.{$day}")
                    ->label(ucfirst(now()->startOfWeek()->addDays($day - 1)->translatedFormat('l')))
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->placeholder(fn (Get $get): string => (string) (int) $get($general)),
                range(1, 7),
            ))
            ->columnSpanFull();
    }

    private static function weekSchedule(string $name): Repeater
    {
        return Repeater::make($name)
            ->hiddenLabel()
            ->addable(false)
            ->deletable(false)
            ->reorderable(false)
            ->columns(4)
            ->itemLabel(fn (array $state): string => now()->startOfWeek()->addDays(((int) ($state['day'] ?? 1)) - 1)->translatedFormat('l'))
            ->schema([
                Hidden::make('day'),
                Toggle::make('is_open')->label(__('Open'))->inline(false)->live(),
                TimePicker::make('opens')->label(__('From'))->seconds(false)->visible(fn (Get $get): bool => (bool) $get('is_open'))->required(fn (Get $get): bool => (bool) $get('is_open')),
                TimePicker::make('closes')->label(__('Until'))->seconds(false)->visible(fn (Get $get): bool => (bool) $get('is_open'))->required(fn (Get $get): bool => (bool) $get('is_open'))->after('opens'),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label(__('Save'))->submit('save'),
                    ]),
                ]),
        ]);
    }

    public function save(ShopSettings $settings): void
    {
        $state = $this->form->getState();
        foreach (['opening_hours', 'kitchen_hours'] as $schedule) {
            if (! isset($state[$schedule])) {
                continue;
            }

            $state[$schedule] = array_values(array_map(fn (array $day): array => [
                'day' => (int) $day['day'],
                'is_open' => (bool) $day['is_open'],
                'opens' => isset($day['opens']) ? substr((string) $day['opens'], 0, 5) : null,
                'closes' => isset($day['closes']) ? substr((string) $day['closes'], 0, 5) : null,
            ], $state[$schedule]));
        }

        if (isset($state['holidays'])) {
            $state['holidays'] = array_values(array_map(fn (array $holiday): array => [
                'starts_on' => (string) $holiday['starts_on'],
                'ends_on' => (string) $holiday['ends_on'],
                'announce_from' => filled($holiday['announce_from'] ?? null) ? (string) $holiday['announce_from'] : null,
                'message' => filled($holiday['message'] ?? null) ? (string) $holiday['message'] : null,
            ], (array) $state['holidays']));
        }

        foreach (FulfilmentType::cases() as $type) {
            $key = "{$type->value}_slot_capacity_by_weekday";

            if (isset($state[$key])) {
                $state[$key] = array_map(fn (mixed $capacity): ?int => is_numeric($capacity) ? (int) $capacity : null, (array) $state[$key]);
            }
        }

        if (filled($state['new_mollie_api_key'] ?? null)) {
            $settings->storeMollieApiKey($state['new_mollie_api_key']);
        } elseif ($state['forget_mollie_api_key'] ?? false) {
            $settings->forgetMollieApiKey();
        }

        if (filled($state['new_paynl_api_token'] ?? null)) {
            $settings->storePayNlApiToken($state['new_paynl_api_token']);
        } elseif ($state['forget_paynl_api_token'] ?? false) {
            $settings->forgetPayNlApiToken();
        }

        $settings->update($state);
        $this->data['new_paynl_api_token'] = null;
        $this->data['forget_paynl_api_token'] = false;
        $this->data['new_mollie_api_key'] = null;
        $this->data['forget_mollie_api_key'] = false;

        Notification::make()->title(__('Settings saved'))->success()->send();
    }

    private static function isPayNlChosen(Get $get): bool
    {
        $provider = $get('payment_provider');

        return ($provider instanceof PaymentProvider ? $provider : PaymentProvider::tryFrom((string) $provider)) === PaymentProvider::PayNl;
    }
}
