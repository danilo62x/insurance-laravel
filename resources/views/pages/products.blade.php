<x-layout.public :pageTitle="$pageTitle ?? null">
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8" x-data>
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('products.pageTitle')"></h1>
            <p class="mt-3 text-muted" x-text="$t('products.pageSubtitle')"></p>
        </div>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (\App\Support\InData::products() as $p)
                <x-ins.product-card :product="$p" />
            @endforeach
        </div>

        <div class="mt-12 overflow-hidden rounded-3xl bg-brand-500 px-8 py-10 text-center text-white">
            <h2 class="text-2xl font-bold" x-text="$t('products.ctaTitle')"></h2>
            <p class="mt-2 text-brand-100" x-text="$t('products.ctaSubtitle')"></p>
            <a href="{{ route('quote') }}" class="mt-6 inline-flex h-12 items-center gap-2 rounded-lg bg-white px-8 text-sm font-medium text-brand-600 transition hover:bg-brand-50">
                <span x-text="$t('products.quoteCta')"></span> <x-icon name="arrow-right" :size="18" />
            </a>
        </div>
    </section>
</x-layout.public>
