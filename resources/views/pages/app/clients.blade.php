<x-layout.app :pageTitle="$pageTitle ?? null">
    <x-app.page-header title="clients.title" subtitle="clients.subtitle" />

    <div x-data="clientsPage()">
        {{-- Search only --}}
        <div class="surface-card flex flex-col gap-3 rounded-2xl border p-4 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="search" :size="18" /></span>
                <input type="text" x-model="query" @input="page = 1" :placeholder="$t('common.search')"
                    class="h-10 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
            </div>
        </div>

        <div class="surface-card mt-4 overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-themed bg-gray-50 text-left text-xs uppercase tracking-wider text-muted dark:bg-gray-900/40">
                            <th class="px-5 py-3 font-medium" x-text="$t('clients.columns.name')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('clients.columns.kind')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('clients.columns.email')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('clients.columns.location')"></th>
                            <th class="px-5 py-3 text-right font-medium" x-text="$t('clients.columns.policies')"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-themed">
                        <template x-for="c in paged.rows" :key="c.id">
                            <tr class="cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-900/40" @click="open(c)">
                                <td class="px-5 py-3">
                                    <span class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-100 text-sm font-semibold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400" x-text="c.name.charAt(0)"></span>
                                        <span class="font-medium text-heading" x-text="c.name"></span>
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-body" x-text="$t('clients.kinds.' + c.kind)"></td>
                                <td class="px-5 py-3 text-body" x-text="c.email"></td>
                                <td class="px-5 py-3 text-body" x-text="c.city + '/' + c.uf"></td>
                                <td class="px-5 py-3 text-right font-medium text-heading" x-text="H.policiesForClient(S.policies, c.id).length"></td>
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

        <x-ins.drawer>
            <template x-if="current">
                <div>
                    <div class="flex items-center gap-3 border-b border-themed pb-4">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-100 text-lg font-semibold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400" x-text="current.name.charAt(0)"></span>
                        <div>
                            <p class="text-lg font-bold text-heading" x-text="current.name"></p>
                            <p class="text-sm text-muted" x-text="$t('clients.kinds.' + current.kind) + ' · ' + current.document"></p>
                        </div>
                    </div>

                    <dl class="mt-4 grid grid-cols-2 gap-4 text-sm">
                        <div><dt class="text-muted" x-text="$t('clients.columns.email')"></dt><dd class="font-medium text-heading" x-text="current.email"></dd></div>
                        <div><dt class="text-muted" x-text="$t('clients.detail.phone')"></dt><dd class="font-medium text-heading" x-text="current.phone"></dd></div>
                        <div><dt class="text-muted" x-text="$t('clients.columns.location')"></dt><dd class="font-medium text-heading" x-text="current.city + '/' + current.uf"></dd></div>
                        <div><dt class="text-muted" x-text="$t('clients.detail.since')"></dt><dd class="font-medium text-heading" x-text="$date(current.since)"></dd></div>
                    </dl>

                    {{-- Policies --}}
                    <div class="mt-5">
                        <p class="text-sm font-semibold text-heading" x-text="$t('clients.detail.policies')"></p>
                        <div class="mt-2 space-y-1.5">
                            <template x-for="p in H.policiesForClient(S.policies, current.id)" :key="p.id">
                                <div class="flex items-center justify-between rounded-lg border border-themed px-3 py-2 text-sm">
                                    <span class="text-body" x-text="p.number + ' · ' + $t('products.names.' + p.product)"></span>
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium" :class="H.pillClass(H.policyStatusTone(p.status))" x-text="$t('policies.statuses.' + p.status)"></span>
                                </div>
                            </template>
                            <template x-if="H.policiesForClient(S.policies, current.id).length === 0">
                                <p class="text-sm text-muted" x-text="$t('clients.detail.noPolicies')"></p>
                            </template>
                        </div>
                    </div>

                    {{-- Claims --}}
                    <div class="mt-5">
                        <p class="text-sm font-semibold text-heading" x-text="$t('clients.detail.claims')"></p>
                        <div class="mt-2 space-y-1.5">
                            <template x-for="cl in H.claimsForClient(S.claims, current.id)" :key="cl.id">
                                <div class="flex items-center justify-between rounded-lg border border-themed px-3 py-2 text-sm">
                                    <span class="text-body" x-text="cl.number + ' · ' + $t('claims.types.' + cl.type)"></span>
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium" :class="H.pillClass(H.claimStatusTone(cl.status))" x-text="$t('claims.statuses.' + cl.status)"></span>
                                </div>
                            </template>
                            <template x-if="H.claimsForClient(S.claims, current.id).length === 0">
                                <p class="text-sm text-muted" x-text="$t('clients.detail.noClaims')"></p>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </x-ins.drawer>
    </div>

    @push('scripts')
        <script>
            function clientsPage() {
                return {
                    query: '',
                    page: 1,
                    pageSize: 8,
                    drawerOpen: false,
                    current: null,
                    get S() { return Alpine.store('insurance'); },
                    get H() { return window.inHelpers; },
                    get filtered() {
                        const q = this.query.trim().toLowerCase();
                        if (!q) return this.S.clients;
                        return this.S.clients.filter((c) => c.name.toLowerCase().includes(q) || c.email.toLowerCase().includes(q));
                    },
                    get paged() { return this.H.paginate(this.filtered, this.page, this.pageSize); },
                    open(c) { this.current = c; this.drawerOpen = true; },
                };
            }
        </script>
    @endpush
</x-layout.app>
