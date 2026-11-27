<x-layout.app :pageTitle="$pageTitle ?? null">
    <x-app.page-header title="finance.title" subtitle="finance.subtitle" />

    <div x-data="financePage()">
        {{-- KPIs --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-ins.kpi-card icon="check-circle" tone="success" labelKey="finance.kpi.received" valueExpr="$currency(totals.premiumsPaid)" />
            <x-ins.kpi-card icon="clock" tone="warning" labelKey="finance.kpi.pending" valueExpr="$currency(totals.premiumsPending)" />
            <x-ins.kpi-card icon="alert-triangle" tone="error" labelKey="finance.kpi.overdue" valueExpr="$currency(totals.premiumsOverdue)" />
            <x-ins.kpi-card icon="dollar" tone="brand" labelKey="finance.kpi.commissions" valueExpr="$currency(totals.commissions)" />
        </div>

        {{-- Tabs --}}
        <div class="mt-6">
            <div class="flex gap-1 rounded-xl border border-themed bg-gray-50 p-1 dark:bg-gray-900/40 sm:w-fit">
                @foreach (['premiums' => 'premio', 'commissions' => 'comissao'] as $tab => $kind)
                    <button type="button" @click="tab = '{{ $tab }}'; page = 1"
                        class="rounded-lg px-4 py-2 text-sm font-medium transition"
                        :class="tab === '{{ $tab }}' ? 'bg-card-bg text-heading shadow-theme-xs' : 'text-muted hover:text-heading'"
                        x-text="$t('finance.tabs.{{ $tab }}')"></button>
                @endforeach
            </div>

            <div class="surface-card mt-4 overflow-hidden rounded-2xl border">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-themed bg-gray-50 text-left text-xs uppercase tracking-wider text-muted dark:bg-gray-900/40">
                                <th class="px-5 py-3 font-medium" x-text="$t('finance.columns.policy')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('finance.columns.client')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('finance.columns.date')"></th>
                                <th class="px-5 py-3 text-right font-medium" x-text="$t('finance.columns.amount')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('finance.columns.status')"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-themed">
                            <template x-for="p in paged.rows" :key="p.id">
                                <tr>
                                    <td class="px-5 py-3 font-medium text-heading" x-text="H.policyNumber(S.policies, p.policyId)"></td>
                                    <td class="px-5 py-3 text-body" x-text="H.clientName(S.clients, p.clientId)"></td>
                                    <td class="px-5 py-3 text-body" x-text="$date(p.date)"></td>
                                    <td class="px-5 py-3 text-right font-medium text-heading" x-text="$currency(p.amount)"></td>
                                    <td class="px-5 py-3"><span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium" :class="H.pillClass(H.paymentStatusTone(p.status))" x-text="$t('finance.statuses.' + p.status)"></span></td>
                                </tr>
                            </template>
                            <template x-if="paged.rows.length === 0">
                                <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-muted" x-text="$t('common.noResults')"></td></tr>
                            </template>
                        </tbody>
                    </table>
                </div>
                <x-ins.pagination />
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function financePage() {
                return {
                    tab: 'premiums',
                    page: 1,
                    pageSize: 10,
                    get S() { return Alpine.store('insurance'); },
                    get H() { return window.inHelpers; },
                    get totals() { return this.H.financeTotals(this.S.payments); },
                    get list() {
                        const kind = this.tab === 'commissions' ? 'comissao' : 'premio';
                        return this.S.payments
                            .filter((p) => p.kind === kind)
                            .sort((a, b) => +new Date(b.date) - +new Date(a.date));
                    },
                    get paged() { return this.H.paginate(this.list, this.page, this.pageSize); },
                };
            }
        </script>
    @endpush
</x-layout.app>
