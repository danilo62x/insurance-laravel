<x-layout.app :pageTitle="$pageTitle ?? null">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <x-app.page-header title="dashboard.title" subtitle="dashboard.subtitle" />

    <div x-data="{
        get S() { return $store.insurance; },
        get H() { return window.inHelpers; },
        get m() { return this.H.metrics(this.S.policies, this.S.claims); },
    }">
        {{-- ── KPIs ──────────────────────────────────────────────────── --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-ins.kpi-card icon="shield-check" tone="brand" labelKey="dashboard.kpi.activePolicies" valueExpr="m.activePolicies" />
            <x-ins.kpi-card icon="dollar" tone="success" labelKey="dashboard.kpi.premium" valueExpr="$currencyShort(m.totalPremium)" />
            <x-ins.kpi-card icon="alert-triangle" tone="warning" labelKey="dashboard.kpi.openClaims" valueExpr="m.openClaims" hintKey="dashboard.kpi.openClaimsHint" />
            <x-ins.kpi-card icon="refresh-cw" tone="blue-light" labelKey="dashboard.kpi.renewals" valueExpr="m.upcomingRenewals" hintKey="dashboard.kpi.renewalsHint" />
        </div>

        {{-- ── Charts ────────────────────────────────────────────────── --}}
        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            {{-- Premium x claims area --}}
            <div class="surface-card rounded-2xl border p-5 lg:col-span-2">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.premiumChartTitle')"></h3>
                <div x-data="premiumChart()" x-init="render()" @theme-changed.window="render()" class="mt-3"><div x-ref="chart"></div></div>
            </div>
            {{-- By product donut --}}
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.byProductTitle')"></h3>
                <div x-data="productDonut()" x-init="render()" @theme-changed.window="render()" class="mt-3"><div x-ref="chart"></div></div>
            </div>
        </div>

        {{-- ── Loss ratio + renewals ─────────────────────────────────── --}}
        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            {{-- Loss ratio --}}
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.lossRatioTitle')"></h3>
                <div class="mt-6 flex flex-col items-center">
                    <p class="text-5xl font-bold" :class="H.lossRatioColor(m.lossRatio)" x-text="$percent(m.lossRatio)"></p>
                    <p class="mt-2 text-sm text-muted"
                        x-text="m.lossRatio < 60 ? $t('dashboard.lossHealthy') : m.lossRatio < 80 ? $t('dashboard.lossWatch') : $t('dashboard.lossHigh')"></p>
                    <div class="mt-4 h-2 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                        <div class="h-full rounded-full bg-brand-500" :style="`width: ${Math.min(100, m.lossRatio)}%`"></div>
                    </div>
                </div>
            </div>

            {{-- Renewals --}}
            <div class="surface-card rounded-2xl border p-5 lg:col-span-2">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.renewalsTitle')"></h3>
                <div class="mt-3 divide-y divide-themed">
                    <template x-for="p in H.upcomingRenewals(S.policies).slice(0, 5)" :key="p.id">
                        <div class="flex items-center justify-between gap-3 py-3">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                                    <x-icon name="refresh-cw" :size="16" />
                                </span>
                                <div>
                                    <p class="text-sm font-medium text-heading" x-text="p.number"></p>
                                    <p class="text-xs text-muted" x-text="H.clientName(S.clients, p.clientId)"></p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold text-heading" x-text="$currency(p.premium)"></p>
                                <p class="text-xs text-warning-600 dark:text-warning-400" x-text="$t('dashboard.inDays', { count: H.daysUntil(p.endDate) })"></p>
                            </div>
                        </div>
                    </template>
                    <template x-if="H.upcomingRenewals(S.policies).length === 0">
                        <p class="py-6 text-center text-sm text-muted" x-text="$t('dashboard.noRenewals')"></p>
                    </template>
                </div>
            </div>
        </div>

        {{-- ── Recent policies ───────────────────────────────────────── --}}
        <div class="surface-card mt-6 rounded-2xl border p-5">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.recentTitle')"></h3>
                <a href="{{ route('app.policies') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400" x-text="$t('common.viewAll')"></a>
            </div>
            <div class="mt-3 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-themed text-left text-xs uppercase tracking-wider text-muted">
                            <th class="py-2 pr-4 font-medium" x-text="$t('policies.columns.number')"></th>
                            <th class="py-2 pr-4 font-medium" x-text="$t('policies.columns.client')"></th>
                            <th class="py-2 pr-4 font-medium" x-text="$t('policies.columns.product')"></th>
                            <th class="py-2 pr-4 text-right font-medium" x-text="$t('policies.columns.premium')"></th>
                            <th class="py-2 font-medium" x-text="$t('policies.columns.status')"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-themed">
                        <template x-for="p in H.recentPolicies(S.policies, 5)" :key="p.id">
                            <tr>
                                <td class="py-3 pr-4 font-medium text-heading" x-text="p.number"></td>
                                <td class="py-3 pr-4 text-body" x-text="H.clientName(S.clients, p.clientId)"></td>
                                <td class="py-3 pr-4 text-body" x-text="$t('products.names.' + p.product)"></td>
                                <td class="py-3 pr-4 text-right font-medium text-heading" x-text="$currency(p.premium)"></td>
                                <td class="py-3">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium" :class="H.pillClass(H.policyStatusTone(p.status))" x-text="$t('policies.statuses.' + p.status)"></span>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function premiumChart() {
                return {
                    chart: null,
                    render() {
                        const S = Alpine.store('insurance');
                        const series = S.premiumSeries;
                        const opts = {
                            ...window.inChart.base(),
                            series: [
                                { name: window.I18n.t('dashboard.premiumWritten'), data: series.map((s) => s.premium) },
                                { name: window.I18n.t('dashboard.claimsPaid'), data: series.map((s) => s.claims) },
                            ],
                            chart: { ...window.inChart.base().chart, type: 'area', height: 300 },
                            fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
                            xaxis: { categories: series.map((s) => window.inHelpers.formatMonth(s.date)) },
                            yaxis: { labels: { formatter: (v) => window.inHelpers.formatCompact(v) } },
                        };
                        if (this.chart) this.chart.destroy();
                        this.chart = new ApexCharts(this.$refs.chart, opts);
                        this.chart.render();
                    },
                };
            }
            function productDonut() {
                return {
                    chart: null,
                    render() {
                        const S = Alpine.store('insurance');
                        const slices = window.inHelpers.premiumByProduct(S.policies);
                        const opts = {
                            ...window.inChart.base(),
                            series: slices.map((s) => s.premium),
                            labels: slices.map((s) => window.I18n.t('products.names.' + s.product)),
                            chart: { ...window.inChart.base().chart, type: 'donut', height: 300 },
                            legend: { ...window.inChart.base().legend, position: 'bottom' },
                            plotOptions: { pie: { donut: { size: '68%' } } },
                        };
                        if (this.chart) this.chart.destroy();
                        this.chart = new ApexCharts(this.$refs.chart, opts);
                        this.chart.render();
                    },
                };
            }
            // Re-render charts when dark mode toggles.
            document.addEventListener('alpine:initialized', () => {
                Alpine.effect(() => {
                    Alpine.store('ui').darkMode;
                    Alpine.store('ui').lang;
                    window.dispatchEvent(new CustomEvent('theme-changed'));
                });
            });
        </script>
    @endpush
</x-layout.app>
