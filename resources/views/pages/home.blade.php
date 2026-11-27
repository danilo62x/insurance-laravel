<x-layout.public :pageTitle="$pageTitle ?? null">
    {{-- ── Hero ───────────────────────────────────────────────────────── --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-brand-50 via-white to-white dark:from-brand-500/10 dark:via-gray-dark dark:to-gray-dark"></div>
        <div class="absolute -top-24 -right-24 -z-10 h-96 w-96 rounded-full bg-brand-200/40 blur-3xl dark:bg-brand-500/10"></div>
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:py-24 lg:px-8" x-data>
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-brand-50 px-3 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                    <x-icon name="shield-check" :size="14" /> <span x-text="$t('home.badge')"></span>
                </span>
                <h1 class="mt-5 text-4xl font-bold leading-tight text-heading sm:text-5xl" x-text="$t('home.heroTitle')"></h1>
                <p class="mt-5 max-w-lg text-lg text-muted" x-text="$t('home.heroSubtitle')"></p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('quote') }}" class="flex h-12 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600">
                        <span x-text="$t('home.ctaQuote')"></span> <x-icon name="arrow-right" :size="18" />
                    </a>
                    <a href="{{ route('products') }}" class="flex h-12 items-center rounded-lg border border-themed px-6 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('home.ctaProducts')"></a>
                </div>
                <div class="mt-6 flex flex-wrap gap-x-6 gap-y-2 text-sm text-muted">
                    <span class="inline-flex items-center gap-1.5"><x-icon name="check-circle" :size="16" class="text-success-500" /> <span x-text="$t('home.trust1')"></span></span>
                    <span class="inline-flex items-center gap-1.5"><x-icon name="check-circle" :size="16" class="text-success-500" /> <span x-text="$t('home.trust2')"></span></span>
                </div>
            </div>

            <div class="relative">
                <div class="surface-card rounded-3xl border p-6 shadow-theme-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-muted" x-text="$t('home.cardTitle')"></p>
                            <p class="text-lg font-semibold text-heading" x-text="$t('home.cardSubtitle')"></p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-success-50 px-2.5 py-1 text-xs font-medium text-success-700 dark:bg-success-500/15 dark:text-success-400">
                            <span class="h-1.5 w-1.5 rounded-full bg-success-500"></span><span x-text="$t('home.cardActive')"></span>
                        </span>
                    </div>
                    <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @foreach (\App\Support\InData::products() as $p)
                            <a href="{{ route('product.detail', $p['slug']) }}" class="flex items-center gap-3 rounded-xl border border-themed p-3 transition hover:border-brand-300">
                                <x-ins.product-icon :type="$p['type']" :size="20" box="h-10 w-10" />
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-heading" x-text="$t('products.names.{{ $p['type'] }}')"></p>
                                    <p class="text-xs text-muted"><span x-text="$t('products.fromLabel')"></span> <span x-text="$currency({{ $p['premiumFrom'] }})"></span><span x-text="$t('common.perMonth')"></span></p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── Products ───────────────────────────────────────────────────── --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8" x-data>
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-bold text-heading" x-text="$t('home.productsTitle')"></h2>
            <p class="mt-3 text-muted" x-text="$t('home.productsSubtitle')"></p>
        </div>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (\App\Support\InData::products() as $p)
                <x-ins.product-card :product="$p" />
            @endforeach
        </div>
    </section>

    {{-- ── Why ────────────────────────────────────────────────────────── --}}
    <section class="border-y border-themed bg-gray-50 dark:bg-gray-900/40">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8" x-data>
            <h2 class="text-center text-3xl font-bold text-heading" x-text="$t('home.whyTitle')"></h2>
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (['coverage' => 'shield-check', 'fast' => 'zap', 'support' => 'phone', 'price' => 'dollar'] as $key => $icon)
                    <div class="surface-card rounded-2xl border p-6">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                            <x-icon name="{{ $icon }}" :size="22" />
                        </span>
                        <h3 class="mt-4 text-base font-semibold text-heading" x-text="$t('home.why.{{ $key }}.title')"></h3>
                        <p class="mt-1.5 text-sm text-muted" x-text="$t('home.why.{{ $key }}.desc')"></p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ── Stats ──────────────────────────────────────────────────────── --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8" x-data>
        <div class="grid gap-8 rounded-3xl bg-brand-500 p-10 text-center text-white sm:grid-cols-2 lg:grid-cols-4">
            @foreach (['clients' => '250 mil+', 'insured' => 'R$ 4,8 bi', 'claims' => '98%', 'rating' => '4,9/5'] as $key => $val)
                <div>
                    <p class="text-3xl font-bold">{{ $val }}</p>
                    <p class="mt-1 text-sm text-brand-100" x-text="$t('home.stats.{{ $key }}')"></p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ── Testimonials ───────────────────────────────────────────────── --}}
    <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8" x-data>
        <h2 class="text-center text-3xl font-bold text-heading" x-text="$t('home.testimonialsTitle')"></h2>
        <div class="mt-10 grid gap-6 lg:grid-cols-3">
            @foreach (['t1' => 'Mariana A.', 't2' => 'Rafael T.', 't3' => 'Juliana C.'] as $key => $name)
                <figure class="surface-card flex flex-col rounded-2xl border p-6">
                    <div class="flex gap-0.5 text-warning-400">
                        @for ($i = 0; $i < 5; $i++)<x-icon name="star" :size="16" class="fill-current" />@endfor
                    </div>
                    <blockquote class="mt-4 flex-1 text-sm text-body" x-text="$t('home.testimonials.{{ $key }}')"></blockquote>
                    <figcaption class="mt-4 flex items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-100 text-sm font-semibold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">{{ mb_substr($name, 0, 1) }}</span>
                        <span class="text-sm font-medium text-heading">{{ $name }}</span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </section>

    {{-- ── CTA ────────────────────────────────────────────────────────── --}}
    <section class="border-t border-themed bg-gray-50 dark:bg-gray-900/40">
        <div class="mx-auto max-w-3xl px-4 py-16 text-center sm:px-6 lg:px-8" x-data>
            <h2 class="text-3xl font-bold text-heading" x-text="$t('home.ctaTitle')"></h2>
            <p class="mt-3 text-muted" x-text="$t('home.ctaSubtitle')"></p>
            <a href="{{ route('quote') }}" class="mt-8 inline-flex h-12 items-center gap-2 rounded-lg bg-brand-500 px-8 text-sm font-medium text-white transition hover:bg-brand-600">
                <span x-text="$t('home.ctaQuote')"></span> <x-icon name="arrow-right" :size="18" />
            </a>
        </div>
    </section>
</x-layout.public>
