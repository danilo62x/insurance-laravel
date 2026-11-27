{{-- Pagination — reads `paged` + `page` from the surrounding x-data scope.
     Mirrors components/ui/Pagination.tsx. --}}
<div class="flex items-center justify-between border-t border-themed px-5 py-3 text-sm" x-show="paged.total > 0">
    <p class="text-muted" x-text="$t('common.showing', {
        from: (paged.page - 1) * pageSize + 1,
        to: Math.min(paged.page * pageSize, paged.total),
        total: paged.total
    })"></p>
    <div class="flex items-center gap-1">
        <button type="button" @click="page = Math.max(1, page - 1)" :disabled="paged.page <= 1"
            class="flex h-8 items-center gap-1 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:bg-gray-50 disabled:opacity-40 dark:hover:bg-gray-800">
            <x-icon name="chevron-left" :size="14" /> <span x-text="$t('common.previous')"></span>
        </button>
        <span class="px-2 text-muted"><span x-text="paged.page"></span> / <span x-text="paged.pageCount"></span></span>
        <button type="button" @click="page = Math.min(paged.pageCount, page + 1)" :disabled="paged.page >= paged.pageCount"
            class="flex h-8 items-center gap-1 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:bg-gray-50 disabled:opacity-40 dark:hover:bg-gray-800">
            <span x-text="$t('common.next')"></span> <x-icon name="chevron-right" :size="14" />
        </button>
    </div>
</div>
