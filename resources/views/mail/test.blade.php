<x-mail::message>
# {{ __('Sending mail works') }}

{{ __('This test mail was sent from the admin of :shop. Order and reservation mails go out the same way, from :address.', ['shop' => app(\App\Services\ShopSettings::class)->shopName(), 'address' => config('mail.from.address')]) }}

{{ app(\App\Services\ShopSettings::class)->shopName() }}
</x-mail::message>
