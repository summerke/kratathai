@props(['title', 'intro' => null])
<div class="container-shop flex justify-center py-12 sm:py-20">
    <div class="card w-full max-w-md p-6 sm:p-8">
        <h1 class="text-3xl font-bold">{{ $title }}</h1>
        @if ($intro)
            <p class="mt-2 text-subtle">{{ $intro }}</p>
        @endif
        <div class="mt-6">
            {{ $slot }}
        </div>
    </div>
</div>
