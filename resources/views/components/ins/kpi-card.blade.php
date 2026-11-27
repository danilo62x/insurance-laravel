@props([
    'icon' => 'shield',
    'tone' => 'brand',         {{-- brand|success|warning|error|blue-light --}}
    'labelKey' => '',
    'valueExpr' => '0',        {{-- Alpine expression for the value --}}
    'hintKey' => null,
])
@php($tones = [
    'brand' => 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400',
    'success' => 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-400',
    'warning' => 'bg-warning-50 text-warning-600 dark:bg-warning-500/15 dark:text-warning-400',
    'error' => 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-400',
    'blue-light' => 'bg-blue-light-50 text-blue-light-600 dark:bg-blue-light-500/15 dark:text-blue-light-400',
])
{{-- KPI card — mirrors components/ins/KpiCard.tsx. --}}
<div class="surface-card rounded-2xl border p-5" x-data>
    <div class="flex items-center justify-between">
        <span class="flex h-11 w-11 items-center justify-center rounded-xl {{ $tones[$tone] ?? $tones['brand'] }}">
            <x-icon :name="$icon" :size="22" />
        </span>
    </div>
    <p class="mt-4 text-2xl font-bold text-heading" x-text="{{ $valueExpr }}"></p>
    <p class="mt-1 text-sm text-muted" x-text="$t('{{ $labelKey }}')"></p>
    @if ($hintKey)
        <p class="mt-0.5 text-xs text-muted" x-text="$t('{{ $hintKey }}')"></p>
    @endif
</div>
