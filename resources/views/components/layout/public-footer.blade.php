<footer class="border-t border-themed bg-card-bg surface-card" x-data>
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-8 lg:flex-row">
            <div class="max-w-sm">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500 text-white">
                        <x-icon name="umbrella" :size="18" />
                    </span>
                    <span class="text-lg font-bold text-heading" x-text="$t('brand')"></span>
                </a>
                <p class="mt-4 text-sm text-muted" x-text="$t('footer.tagline')"></p>
                <p class="mt-3 text-xs text-muted" x-text="$t('footer.legal')"></p>
            </div>
            <div class="flex flex-wrap gap-16">
                <div>
                    <p class="text-sm font-semibold text-heading" x-text="$t('footer.productsTitle')"></p>
                    <div class="mt-3 flex flex-col gap-2 text-sm">
                        @foreach (['auto', 'vida', 'residencial', 'saude', 'viagem'] as $slug)
                            <a href="{{ route('product.detail', $slug) }}" class="text-muted transition hover:text-brand-600" x-text="$t('products.names.{{ $slug }}')"></a>
                        @endforeach
                    </div>
                </div>
                <div>
                    <p class="text-sm font-semibold text-heading" x-text="$t('footer.companyTitle')"></p>
                    <div class="mt-3 flex flex-col gap-2 text-sm">
                        <a href="{{ route('about') }}" class="text-muted transition hover:text-brand-600" x-text="$t('nav.about')"></a>
                        <a href="{{ route('contact') }}" class="text-muted transition hover:text-brand-600" x-text="$t('nav.contact')"></a>
                        <a href="{{ route('quote') }}" class="text-muted transition hover:text-brand-600" x-text="$t('nav.quote')"></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-themed pt-6 sm:flex-row">
            <p class="text-xs text-muted">© {{ date('Y') }} <span x-text="$t('brand')"></span>. <span x-text="$t('footer.rights')"></span></p>
            <div class="flex items-center gap-3">
                @foreach (['github', 'slack', 'globe'] as $icon)
                    <a href="#" aria-label="{{ $icon }}"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-themed text-muted transition hover:text-brand-500">
                        <x-icon name="{{ $icon }}" :size="16" />
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</footer>
