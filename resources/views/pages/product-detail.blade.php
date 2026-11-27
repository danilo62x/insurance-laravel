<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($type = $product['type'])
    <section class="relative overflow-hidden border-b border-themed">
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-brand-50 via-white to-white dark:from-brand-500/10 dark:via-gray-dark dark:to-gray-dark"></div>
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" x-data>
            <nav class="mb-5">
                <ol class="flex flex-wrap items-center gap-1.5 text-sm">
                    <li><a href="{{ route('home') }}" class="text-muted hover:text-brand-600" x-text="$t('nav.home')"></a></li>
                    <li class="text-gray-400"><x-icon name="chevron-right" :size="14" /></li>
                    <li><a href="{{ route('products') }}" class="text-muted hover:text-brand-600" x-text="$t('nav.products')"></a></li>
                    <li class="text-gray-400"><x-icon name="chevron-right" :size="14" /></li>
                    <li class="font-medium text-heading" x-text="$t('products.names.{{ $type }}')"></li>
                </ol>
            </nav>
            <div class="flex flex-col gap-6 sm:flex-row sm:items-start sm:justify-between">
                <div class="max-w-2xl">
                    <x-ins.product-icon :type="$type" :size="28" box="h-14 w-14" />
                    <h1 class="mt-4 text-3xl font-bold text-heading sm:text-4xl" x-text="$t('products.names.{{ $type }}')"></h1>
                    <p class="mt-3 text-lg text-muted" x-text="$t('products.long.{{ $type }}')"></p>
                </div>
                <div class="surface-card shrink-0 rounded-2xl border p-5 text-center">
                    <p class="text-xs text-muted" x-text="$t('products.fromLabel')"></p>
                    <p class="text-2xl font-bold text-heading"><span x-text="$currency({{ $product['premiumFrom'] }})"></span></p>
                    <p class="text-sm text-muted" x-text="$t('common.perMonth')"></p>
                    <a href="{{ route('quote', ['produto' => $type]) }}" class="mt-4 flex h-11 items-center justify-center rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('products.quoteCta')"></a>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8" x-data>
        <div class="grid gap-12 lg:grid-cols-2">
            {{-- Coverages --}}
            <div>
                <h2 class="text-2xl font-bold text-heading" x-text="$t('products.coveragesTitle')"></h2>
                <p class="mt-1 text-sm text-muted" x-text="$t('products.coveragesSubtitle')"></p>
                <ul class="mt-6 space-y-3">
                    @foreach ($product['coverages'] as $cov)
                        <li class="surface-card flex items-center justify-between gap-4 rounded-xl border p-4">
                            <span class="flex items-center gap-3">
                                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-400"><x-icon name="check" :size="18" /></span>
                                <span class="text-sm font-medium text-heading" x-text="$t('products.coverages.{{ $cov['key'] }}')"></span>
                            </span>
                            <span class="shrink-0 text-sm font-semibold text-brand-600 dark:text-brand-400">
                                @if (is_null($cov['limit']))
                                    <span x-text="$t('products.included')"></span>
                                @else
                                    <span class="text-muted" x-text="$t('products.upTo')"></span> <span x-text="$currencyShort({{ $cov['limit'] }})"></span>
                                @endif
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Benefits --}}
            <div>
                <h2 class="text-2xl font-bold text-heading" x-text="$t('products.benefitsTitle')"></h2>
                <div class="mt-6 space-y-4">
                    @for ($i = 0; $i < $product['benefits']; $i++)
                        <div class="flex gap-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"><x-icon name="shield-check" :size="20" /></span>
                            <div>
                                <h3 class="text-base font-semibold text-heading" x-text="$t('products.benefits.{{ $type }}.{{ $i }}.title')"></h3>
                                <p class="mt-0.5 text-sm text-muted" x-text="$t('products.benefits.{{ $type }}.{{ $i }}.desc')"></p>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        {{-- FAQ --}}
        <div class="mt-16 max-w-3xl" x-data="{ open: 0 }">
            <h2 class="text-2xl font-bold text-heading" x-text="$t('products.faqTitle')"></h2>
            <div class="mt-6 space-y-3">
                @for ($i = 0; $i < $product['faqCount']; $i++)
                    <div class="surface-card overflow-hidden rounded-xl border">
                        <button type="button" @click="open = open === {{ $i }} ? -1 : {{ $i }}" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left">
                            <span class="text-sm font-medium text-heading" x-text="$t('products.faq.{{ $type }}.{{ $i }}.q')"></span>
                            <x-icon name="chevron-down" :size="18" class="shrink-0 text-muted transition" ::class="open === {{ $i }} ? 'rotate-180' : ''" />
                        </button>
                        <div x-show="open === {{ $i }}" x-collapse>
                            <p class="px-5 pb-4 text-sm text-muted" x-text="$t('products.faq.{{ $type }}.{{ $i }}.a')"></p>
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        <div class="mt-14 overflow-hidden rounded-3xl bg-brand-500 px-8 py-10 text-center text-white">
            <h2 class="text-2xl font-bold" x-text="$t('products.ctaTitle')"></h2>
            <p class="mt-2 text-brand-100" x-text="$t('products.ctaSubtitle')"></p>
            <a href="{{ route('quote', ['produto' => $type]) }}" class="mt-6 inline-flex h-12 items-center gap-2 rounded-lg bg-white px-8 text-sm font-medium text-brand-600 transition hover:bg-brand-50">
                <span x-text="$t('products.quoteCta')"></span> <x-icon name="arrow-right" :size="18" />
            </a>
        </div>
    </section>
</x-layout.public>
