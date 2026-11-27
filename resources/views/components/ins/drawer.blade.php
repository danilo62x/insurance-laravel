{{-- Slide-over drawer — reads `drawerOpen` from the surrounding x-data scope.
     Mirrors components/ui/Drawer.tsx. --}}
<div x-show="drawerOpen" x-cloak class="fixed inset-0 z-[80]" @keydown.escape.window="drawerOpen = false">
    <div x-show="drawerOpen" x-transition.opacity class="absolute inset-0 bg-gray-900/50" @click="drawerOpen = false"></div>
    <div x-show="drawerOpen"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
        class="surface-card absolute right-0 top-0 flex h-full w-full max-w-md flex-col border-l shadow-theme-xl">
        <div class="flex items-center justify-between border-b border-themed px-5 py-4">
            <p class="text-sm font-semibold text-heading" x-text="$t('common.details')"></p>
            <button type="button" @click="drawerOpen = false" class="flex h-8 w-8 items-center justify-center rounded-lg text-muted hover:bg-gray-50 dark:hover:bg-gray-800"><x-icon name="x" :size="18" /></button>
        </div>
        <div class="flex-1 overflow-y-auto p-5">
            {{ $slot }}
        </div>
    </div>
</div>
