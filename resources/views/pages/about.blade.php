<x-layout.public :pageTitle="$pageTitle ?? null">
    <section class="relative overflow-hidden border-b border-themed">
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-brand-50 via-white to-white dark:from-brand-500/10 dark:via-gray-dark dark:to-gray-dark"></div>
        <div class="mx-auto max-w-4xl px-4 py-16 text-center sm:px-6 lg:px-8" x-data>
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('about.title')"></h1>
            <p class="mt-4 text-lg text-muted" x-text="$t('about.subtitle')"></p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8" x-data>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach (['founded' => '2012', 'clients' => '250 mil+', 'team' => '480', 'states' => '27'] as $key => $val)
                <div class="surface-card rounded-2xl border p-6 text-center">
                    <p class="text-3xl font-bold text-brand-600 dark:text-brand-400">{{ $val }}</p>
                    <p class="mt-1 text-sm text-muted" x-text="$t('about.stats.{{ $key }}')"></p>
                </div>
            @endforeach
        </div>

        <div class="mt-12 grid gap-6 lg:grid-cols-2">
            <div class="surface-card rounded-2xl border p-8">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"><x-icon name="rocket" :size="22" /></span>
                <h2 class="mt-4 text-xl font-bold text-heading" x-text="$t('about.missionTitle')"></h2>
                <p class="mt-2 text-muted" x-text="$t('about.missionBody')"></p>
            </div>
            <div class="surface-card rounded-2xl border p-8">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-400"><x-icon name="globe" :size="22" /></span>
                <h2 class="mt-4 text-xl font-bold text-heading" x-text="$t('about.visionTitle')"></h2>
                <p class="mt-2 text-muted" x-text="$t('about.visionBody')"></p>
            </div>
        </div>

        <div class="mt-12">
            <h2 class="text-center text-2xl font-bold text-heading" x-text="$t('about.valuesTitle')"></h2>
            <div class="mt-8 grid gap-6 sm:grid-cols-3">
                @foreach (['trust' => 'shield-check', 'care' => 'heart', 'agility' => 'zap'] as $key => $icon)
                    <div class="surface-card rounded-2xl border p-6 text-center">
                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"><x-icon name="{{ $icon }}" :size="24" /></span>
                        <h3 class="mt-4 text-base font-semibold text-heading" x-text="$t('about.values.{{ $key }}.title')"></h3>
                        <p class="mt-1.5 text-sm text-muted" x-text="$t('about.values.{{ $key }}.desc')"></p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layout.public>
