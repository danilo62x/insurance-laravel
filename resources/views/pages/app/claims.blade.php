<x-layout.app :pageTitle="$pageTitle ?? null">
    <x-app.page-header title="claims.title" subtitle="claims.subtitle" />

    <div x-data="claimsPage()">
        <x-ins.filter-bar />

        <div class="surface-card mt-4 overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-themed bg-gray-50 text-left text-xs uppercase tracking-wider text-muted dark:bg-gray-900/40">
                            <th class="px-5 py-3 font-medium" x-text="$t('claims.columns.number')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('claims.columns.client')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('claims.columns.type')"></th>
                            <th class="px-5 py-3 text-right font-medium" x-text="$t('claims.columns.amount')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('claims.columns.date')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('claims.columns.status')"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-themed">
                        <template x-for="c in paged.rows" :key="c.id">
                            <tr class="cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-900/40" @click="open(c)">
                                <td class="px-5 py-3 font-medium text-heading" x-text="c.number"></td>
                                <td class="px-5 py-3 text-body" x-text="H.clientName(S.clients, c.clientId)"></td>
                                <td class="px-5 py-3 text-body" x-text="$t('claims.types.' + c.type)"></td>
                                <td class="px-5 py-3 text-right font-medium text-heading" x-text="$currency(c.amount)"></td>
                                <td class="px-5 py-3 text-body" x-text="$date(c.date)"></td>
                                <td class="px-5 py-3"><span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium" :class="H.pillClass(H.claimStatusTone(c.status))" x-text="$t('claims.statuses.' + c.status)"></span></td>
                            </tr>
                        </template>
                        <template x-if="paged.rows.length === 0">
                            <tr><td colspan="6" class="px-5 py-10 text-center text-sm text-muted" x-text="$t('common.noResults')"></td></tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <x-ins.pagination />
        </div>

        <x-ins.drawer>
            <template x-if="current">
                <div>
                    <div class="flex items-start justify-between gap-3 border-b border-themed pb-4">
                        <div>
                            <p class="text-lg font-bold text-heading" x-text="current.number"></p>
                            <p class="text-sm text-muted" x-text="$t('claims.types.' + current.type) + ' · ' + H.clientName(S.clients, current.clientId)"></p>
                        </div>
                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium" :class="H.pillClass(H.claimStatusTone(current.status))" x-text="$t('claims.statuses.' + current.status)"></span>
                    </div>

                    <dl class="mt-4 grid grid-cols-2 gap-4 text-sm">
                        <div><dt class="text-muted" x-text="$t('claims.detail.policy')"></dt><dd class="font-medium text-heading" x-text="H.policyNumber(S.policies, current.policyId)"></dd></div>
                        <div><dt class="text-muted" x-text="$t('claims.detail.product')"></dt><dd class="font-medium text-heading" x-text="$t('products.names.' + current.product)"></dd></div>
                        <div><dt class="text-muted" x-text="$t('claims.columns.amount')"></dt><dd class="font-medium text-heading" x-text="$currency(current.amount)"></dd></div>
                        <div><dt class="text-muted" x-text="$t('claims.columns.date')"></dt><dd class="font-medium text-heading" x-text="$date(current.date)"></dd></div>
                    </dl>

                    {{-- Documents --}}
                    <div class="mt-5">
                        <p class="text-sm font-semibold text-heading" x-text="$t('claims.detail.documents')"></p>
                        <ul class="mt-2 space-y-1.5">
                            <template x-for="doc in current.documents" :key="doc">
                                <li class="flex items-center gap-2 rounded-lg border border-themed px-3 py-2 text-sm text-body">
                                    <x-icon name="file-text" :size="16" class="text-muted" /> <span x-text="doc"></span>
                                </li>
                            </template>
                        </ul>
                    </div>

                    {{-- Timeline --}}
                    <div class="mt-5">
                        <p class="text-sm font-semibold text-heading" x-text="$t('claims.detail.timeline')"></p>
                        <ol class="mt-3 space-y-4 border-l border-themed pl-4">
                            <template x-for="(ev, i) in current.timeline" :key="i">
                                <li class="relative">
                                    <span class="absolute -left-[21px] top-1 h-3 w-3 rounded-full border-2 border-card-bg" :class="'bg-' + (H.claimStatusTone(ev.status) === 'gray' ? 'brand' : H.claimStatusTone(ev.status)) + '-500'"></span>
                                    <p class="text-sm font-medium text-heading" x-text="$t('claims.timeline.' + ev.status)"></p>
                                    <p class="text-xs text-muted" x-text="$date(ev.date)"></p>
                                </li>
                            </template>
                        </ol>
                    </div>

                    {{-- Actions --}}
                    <div class="mt-6 flex flex-wrap gap-2">
                        <template x-for="a in nextActions(current.status)" :key="a">
                            <button type="button" @click="setStatus(a)"
                                class="rounded-lg border border-themed px-3 py-2 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                                x-text="$t('claims.actions.' + a)"></button>
                        </template>
                    </div>
                </div>
            </template>
        </x-ins.drawer>
    </div>

    @push('scripts')
        <script>
            function claimsPage() {
                const FLOW = { aberto: ['analise', 'negado'], analise: ['aprovado', 'negado'], aprovado: ['pago'], negado: [], pago: [] };
                return {
                    filters: { ...window.inHelpers.EMPTY_CLAIM_FILTERS },
                    emptyFilters: { ...window.inHelpers.EMPTY_CLAIM_FILTERS },
                    statusKeys: ['aberto', 'analise', 'aprovado', 'negado', 'pago'],
                    statusI18nPrefix: 'claims.statuses',
                    page: 1,
                    pageSize: 8,
                    drawerOpen: false,
                    current: null,
                    get S() { return Alpine.store('insurance'); },
                    get H() { return window.inHelpers; },
                    get filtered() { return this.H.filterClaims(this.S.claims, this.S.clients, this.filters); },
                    get paged() { return this.H.paginate(this.filtered, this.page, this.pageSize); },
                    open(c) { this.current = c; this.drawerOpen = true; },
                    nextActions(status) { return FLOW[status] || []; },
                    setStatus(s) {
                        this.S.setClaimStatus(this.current.id, s);
                        this.current = this.S.claims.find((x) => x.id === this.current.id);
                        Alpine.store('ui').notifySuccess(window.I18n.t('claims.statusUpdated', { status: window.I18n.t('claims.statuses.' + s) }));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
