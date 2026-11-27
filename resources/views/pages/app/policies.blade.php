<x-layout.app :pageTitle="$pageTitle ?? null">
    <x-app.page-header title="policies.title" subtitle="policies.subtitle" />

    <div x-data="policiesPage()">
        {{-- Filter bar --}}
        <x-ins.filter-bar />

        {{-- Table --}}
        <div class="surface-card mt-4 overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-themed bg-gray-50 text-left text-xs uppercase tracking-wider text-muted dark:bg-gray-900/40">
                            <th class="px-5 py-3 font-medium" x-text="$t('policies.columns.number')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('policies.columns.client')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('policies.columns.product')"></th>
                            <th class="px-5 py-3 text-right font-medium" x-text="$t('policies.columns.premium')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('policies.columns.validity')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('policies.columns.status')"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-themed">
                        <template x-for="p in paged.rows" :key="p.id">
                            <tr class="cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-900/40" @click="open(p)">
                                <td class="px-5 py-3 font-medium text-heading" x-text="p.number"></td>
                                <td class="px-5 py-3 text-body" x-text="H.clientName(S.clients, p.clientId)"></td>
                                <td class="px-5 py-3 text-body" x-text="$t('products.names.' + p.product)"></td>
                                <td class="px-5 py-3 text-right font-medium text-heading" x-text="$currency(p.premium)"></td>
                                <td class="px-5 py-3 text-body" x-text="$date(p.endDate)"></td>
                                <td class="px-5 py-3"><span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium" :class="H.pillClass(H.policyStatusTone(p.status))" x-text="$t('policies.statuses.' + p.status)"></span></td>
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

        {{-- Detail drawer --}}
        <x-ins.drawer>
            <template x-if="current">
                <div>
                    <div class="flex items-start justify-between gap-3 border-b border-themed pb-4">
                        <div>
                            <p class="text-lg font-bold text-heading" x-text="current.number"></p>
                            <p class="text-sm text-muted" x-text="$t('products.names.' + current.product) + ' · ' + H.clientName(S.clients, current.clientId)"></p>
                        </div>
                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium" :class="H.pillClass(H.policyStatusTone(current.status))" x-text="$t('policies.statuses.' + current.status)"></span>
                    </div>

                    <dl class="mt-4 grid grid-cols-2 gap-4 text-sm">
                        <div><dt class="text-muted" x-text="$t('policies.detail.insured')"></dt><dd class="font-medium text-heading" x-text="$currency(current.insuredAmount)"></dd></div>
                        <div><dt class="text-muted" x-text="$t('policies.columns.premium')"></dt><dd class="font-medium text-heading" x-text="$currency(current.premium)"></dd></div>
                        <div><dt class="text-muted" x-text="$t('policies.detail.start')"></dt><dd class="font-medium text-heading" x-text="$date(current.startDate)"></dd></div>
                        <div><dt class="text-muted" x-text="$t('policies.detail.end')"></dt><dd class="font-medium text-heading" x-text="$date(current.endDate)"></dd></div>
                    </dl>

                    {{-- Coverages --}}
                    <div class="mt-5">
                        <p class="text-sm font-semibold text-heading" x-text="$t('products.coveragesTitle')"></p>
                        <ul class="mt-2 flex flex-wrap gap-2">
                            <template x-for="c in current.coverages" :key="c">
                                <li class="rounded-full bg-gray-100 px-2.5 py-1 text-xs text-body dark:bg-gray-800" x-text="$t('products.coverages.' + c)"></li>
                            </template>
                        </ul>
                    </div>

                    {{-- Installments --}}
                    <div class="mt-5">
                        <p class="text-sm font-semibold text-heading" x-text="$t('policies.detail.installments')"></p>
                        <div class="mt-2 space-y-1.5">
                            <template x-for="inst in current.installments" :key="inst.number">
                                <div class="flex items-center justify-between rounded-lg border border-themed px-3 py-2 text-sm">
                                    <span class="text-body" x-text="$t('policies.detail.installment', { n: inst.number }) + ' · ' + $date(inst.dueDate)"></span>
                                    <span class="flex items-center gap-2">
                                        <span class="font-medium text-heading" x-text="$currency(inst.amount)"></span>
                                        <span class="h-2 w-2 rounded-full" :class="inst.paid ? 'bg-success-500' : 'bg-gray-300'"></span>
                                    </span>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Linked claims --}}
                    <div class="mt-5" x-show="H.claimsForPolicy(S.claims, current.id).length">
                        <p class="text-sm font-semibold text-heading" x-text="$t('policies.detail.claims')"></p>
                        <div class="mt-2 space-y-1.5">
                            <template x-for="cl in H.claimsForPolicy(S.claims, current.id)" :key="cl.id">
                                <div class="flex items-center justify-between rounded-lg border border-themed px-3 py-2 text-sm">
                                    <span class="text-body" x-text="cl.number + ' · ' + $t('claims.types.' + cl.type)"></span>
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium" :class="H.pillClass(H.claimStatusTone(cl.status))" x-text="$t('claims.statuses.' + cl.status)"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="mt-6 flex gap-2">
                        <template x-if="current.status === 'ativa'">
                            <button type="button" @click="setStatus('cancelada')" class="flex-1 rounded-lg border border-error-200 px-4 py-2.5 text-sm font-medium text-error-600 transition hover:bg-error-50 dark:border-error-500/30 dark:hover:bg-error-500/10" x-text="$t('policies.cancel')"></button>
                        </template>
                        <template x-if="current.status !== 'ativa'">
                            <button type="button" @click="setStatus('ativa')" class="flex-1 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('policies.activate')"></button>
                        </template>
                    </div>
                </div>
            </template>
        </x-ins.drawer>
    </div>

    @push('scripts')
        <script>
            function policiesPage() {
                return {
                    filters: { ...window.inHelpers.EMPTY_POLICY_FILTERS },
                    emptyFilters: { ...window.inHelpers.EMPTY_POLICY_FILTERS },
                    statusKeys: ['ativa', 'pendente', 'vencida', 'cancelada'],
                    statusI18nPrefix: 'policies.statuses',
                    page: 1,
                    pageSize: 8,
                    drawerOpen: false,
                    current: null,
                    get S() { return Alpine.store('insurance'); },
                    get H() { return window.inHelpers; },
                    get filtered() { return this.H.filterPolicies(this.S.policies, this.S.clients, this.filters); },
                    get paged() { return this.H.paginate(this.filtered, this.page, this.pageSize); },
                    open(p) { this.current = p; this.drawerOpen = true; },
                    setStatus(s) {
                        this.S.setPolicyStatus(this.current.id, s);
                        this.current = this.S.policies.find((x) => x.id === this.current.id);
                        Alpine.store('ui').notifySuccess(s === 'ativa' ? window.I18n.t('policies.activatedToast') : window.I18n.t('policies.cancelledToast'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
