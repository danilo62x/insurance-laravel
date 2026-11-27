{{-- Filter bar — reads `filters` + `H`/`S` from the surrounding x-data scope.
     Mirrors components/ins/FilterBar.tsx (search + product + status + clear). --}}
<div class="surface-card flex flex-col gap-3 rounded-2xl border p-4 sm:flex-row sm:items-center">
    <div class="relative flex-1">
        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="search" :size="18" /></span>
        <input type="text" x-model="filters.query" @input="page = 1" :placeholder="$t('filters.searchPlaceholder')"
            class="h-10 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
    </div>
    <select x-model="filters.product" @change="page = 1" class="h-10 rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900">
        <option value="" x-text="$t('filters.allProducts')"></option>
        @foreach (['auto', 'vida', 'residencial', 'saude', 'viagem'] as $p)
            <option value="{{ $p }}" x-text="$t('products.names.{{ $p }}')"></option>
        @endforeach
    </select>
    <select x-model="filters.status" @change="page = 1" class="h-10 rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900">
        <option value="" x-text="$t('filters.allStatuses')"></option>
        <template x-for="s in statusKeys" :key="s">
            <option :value="s" x-text="$t(statusI18nPrefix + '.' + s)"></option>
        </template>
    </select>
    <button type="button" @click="filters = { ...emptyFilters }; page = 1"
        class="flex h-10 items-center justify-center gap-1.5 rounded-lg border border-themed px-3 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
        <x-icon name="x" :size="16" /> <span x-text="$t('filters.clear')"></span>
    </button>
</div>
