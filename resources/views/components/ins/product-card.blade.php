@props([
    'product' => [],
])
{{-- Insurance product card — mirrors components/ins/ProductCard.tsx. --}}
<a href="{{ route('product.detail', $product['slug']) }}" x-data
    class="surface-card group flex flex-col rounded-2xl border p-6 transition hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-theme-md">
    <x-ins.product-icon :type="$product['type']" :size="24" box="h-12 w-12" />
    <h3 class="mt-4 text-lg font-semibold text-heading" x-text="$t('products.names.{{ $product['type'] }}')"></h3>
    <p class="mt-1.5 flex-1 text-sm text-muted" x-text="$t('products.short.{{ $product['type'] }}')"></p>
    <div class="mt-5 flex items-center justify-between border-t border-themed pt-4">
        <div>
            <p class="text-xs text-muted" x-text="$t('products.fromLabel')"></p>
            <p class="text-base font-bold text-heading"><span x-text="$currency({{ $product['premiumFrom'] }})"></span><span class="text-sm font-normal text-muted" x-text="$t('common.perMonth')"></span></p>
        </div>
        <span class="inline-flex items-center gap-1 text-sm font-medium text-brand-600 transition group-hover:gap-2 dark:text-brand-400">
            <span x-text="$t('products.viewDetails')"></span> <x-icon name="arrow-right" :size="16" />
        </span>
    </div>
</a>
