@props([
    'tone' => 'gray',  {{-- Alpine expression resolving to success|warning|error|brand|gray --}}
    'label' => '',     {{-- Alpine expression resolving to the translated label --}}
])
{{-- Status chip — mirrors components/ins/StatusPill.tsx. `tone` and `label`
     are Alpine expressions evaluated client-side via window.inHelpers.pillClass. --}}
<span x-data
    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
    :class="window.inHelpers.pillClass({{ $tone }})"
    x-text="{{ $label }}"></span>
