{{--
    Toast notifications. Trigger from Livewire with $this->dispatch('notify', message: '...', type: 'success'),
    from a redirect with ->with('notify', ['message' => '...', 'type' => 'success']),
    or from JavaScript with window.dispatchEvent(new CustomEvent('notify', { detail: { message: '...' } })).
--}}
<div
    x-data="{
        toasts: [],
        add(detail) {
            const toast = { id: Date.now() + Math.random(), type: 'success', ...detail };
            this.toasts.push(toast);
            setTimeout(() => this.remove(toast.id), toast.type === 'error' ? 6000 : 4000);
        },
        remove(id) { this.toasts = this.toasts.filter(toast => toast.id !== id) },
    }"
    x-init="@if (session('notify')) add(@js(session('notify'))) @endif"
    x-on:notify.window="add(Array.isArray($event.detail) ? $event.detail[0] : $event.detail)"
    class="pointer-events-none fixed inset-x-0 bottom-0 z-50 flex flex-col items-center gap-2 p-4 sm:items-end sm:p-6"
    aria-live="polite"
    role="status"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-transition:enter="transition duration-300 ease-out-soft"
            x-transition:enter-start="translate-y-3 opacity-0"
            x-transition:leave="transition duration-150 ease-in"
            x-transition:leave-end="opacity-0"
            class="pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-2xl bg-ink p-4 text-sm text-white shadow-xl shadow-black/10"
        >
            <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full" :class="toast.type === 'error' ? 'bg-red-500' : 'bg-white/15'" aria-hidden="true">
                <svg x-show="toast.type !== 'error'" class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                <svg x-show="toast.type === 'error'" class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008" /></svg>
            </span>
            <div class="flex-1">
                <p x-text="toast.message" class="font-medium"></p>
                <a x-show="toast.link" :href="toast.link" x-text="toast.linkLabel" class="mt-1 inline-block font-semibold underline underline-offset-2"></a>
            </div>
            <button type="button" x-on:click="remove(toast.id)" class="-m-1 grid size-8 cursor-pointer place-items-center rounded-full text-white/70 hover:text-white" aria-label="{{ __('Close') }}">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
            </button>
        </div>
    </template>
</div>
