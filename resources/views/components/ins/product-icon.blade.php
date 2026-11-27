@props([
    'type' => 'auto',   {{-- product type literal (auto|vida|residencial|saude|viagem) --}}
    'size' => 22,
    'box' => 'h-11 w-11',
])
@php($icons = ['auto' => 'car', 'vida' => 'shield-check', 'residencial' => 'home', 'saude' => 'heart-pulse', 'viagem' => 'plane'])
{{-- Full literal class strings so Tailwind's scanner keeps them.
     Mirrors components/ins/ProductIcon.tsx tones. --}}
@php($tones = [
    'auto' => 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400',
    'vida' => 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-400',
    'residencial' => 'bg-warning-50 text-warning-600 dark:bg-warning-500/15 dark:text-warning-400',
    'saude' => 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-400',
    'viagem' => 'bg-blue-light-50 text-blue-light-600 dark:bg-blue-light-500/15 dark:text-blue-light-400',
])
<span {{ $attributes->merge(['class' => "flex {$box} shrink-0 items-center justify-center rounded-xl " . ($tones[$type] ?? $tones['auto'])]) }}>
    <x-icon :name="$icons[$type] ?? 'shield'" :size="$size" />
</span>
