<x-layout.app :pageTitle="$pageTitle ?? null">
    <x-app.page-header title="quotes.title" subtitle="quotes.subtitle" />

    <div x-data="quotesPage()">
        <div class="grid gap-4 lg:grid-cols-4">
            @foreach (['nova' => 'brand', 'enviada' => 'warning', 'aceita' => 'success', 'recusada' => 'error'] as $stage => $tone)
                <div class="surface-card flex flex-col rounded-2xl border">
                    <div class="flex items-center justify-between border-b border-themed px-4 py-3">
                        <span class="inline-flex items-center gap-2 text-sm font-semibold text-heading">
                            <span class="h-2 w-2 rounded-full bg-{{ $tone }}-500"></span>
                            <span x-text="$t('quotes.stages.{{ $stage }}')"></span>
                        </span>
                        <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-muted dark:bg-gray-800" x-text="grouped['{{ $stage }}'].length"></span>
                    </div>
                    <div class="flex min-h-[120px] flex-1 flex-col gap-2 p-3">
                        <template x-for="q in grouped['{{ $stage }}']" :key="q.id">
                            <div class="rounded-xl border border-themed bg-card-bg p-3 transition hover:border-brand-300">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-medium text-heading" x-text="q.leadName"></p>
                                        <p class="truncate text-xs text-muted" x-text="q.summary"></p>
                                    </div>
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-white"
                                        :style="`background-color: ${H.productColor(q.product)}`">
                                        <span class="h-2 w-2 rounded-full bg-white"></span>
                                    </span>
                                </div>
                                <div class="mt-2 flex items-center justify-between">
                                    <span class="text-xs text-muted" x-text="q.ref"></span>
                                    <span class="text-sm font-semibold text-heading" x-text="$currency(q.estimatedPremium)"></span>
                                </div>
                                {{-- stage move + convert --}}
                                <div class="mt-2 flex items-center gap-1.5">
                                    <select class="h-8 flex-1 rounded-lg border border-themed bg-gray-50 px-2 text-xs text-body dark:bg-gray-900"
                                        @change="move(q.id, $event.target.value)">
                                        <template x-for="st in stages" :key="st">
                                            <option :value="st" :selected="st === q.stage" x-text="$t('quotes.stages.' + st)"></option>
                                        </template>
                                    </select>
                                    <template x-if="q.stage !== 'aceita' && q.stage !== 'recusada'">
                                        <button type="button" @click="askConvert(q)" :title="$t('quotes.convert')"
                                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-500 text-white transition hover:bg-brand-600">
                                            <x-icon name="check" :size="14" />
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </template>
                        <template x-if="grouped['{{ $stage }}'].length === 0">
                            <p class="py-6 text-center text-xs text-muted" x-text="$t('quotes.dropHere')"></p>
                        </template>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Convert confirm modal --}}
        <div x-show="confirmQuote" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="confirmQuote = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="confirmQuote = null"></div>
            <div class="surface-card relative w-full max-w-md rounded-2xl border p-6 shadow-theme-xl">
                <h3 class="text-lg font-bold text-heading" x-text="$t('quotes.convertTitle')"></h3>
                <p class="mt-2 text-sm text-muted" x-show="confirmQuote"
                    x-text="confirmQuote ? $t('quotes.convertBody', { name: confirmQuote.leadName, product: $t('products.names.' + confirmQuote.product), premium: $currency(confirmQuote.estimatedPremium) }) : ''"></p>
                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" @click="confirmQuote = null" class="rounded-lg border border-themed px-4 py-2.5 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                    <button type="button" @click="convert()" class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('quotes.convertConfirm')"></button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function quotesPage() {
                return {
                    stages: ['nova', 'enviada', 'aceita', 'recusada'],
                    confirmQuote: null,
                    get S() { return Alpine.store('insurance'); },
                    get H() { return window.inHelpers; },
                    get grouped() { return window.inHelpers.quotesByStage(this.S.quotes); },
                    move(id, stage) {
                        this.S.moveQuoteStage(id, stage);
                        Alpine.store('ui').notifySuccess(window.I18n.t('quotes.moved', { stage: window.I18n.t('quotes.stages.' + stage) }));
                    },
                    askConvert(q) { this.confirmQuote = q; },
                    convert() {
                        const policy = this.S.convertQuoteToPolicy(this.confirmQuote.id);
                        this.confirmQuote = null;
                        if (policy) Alpine.store('ui').notifySuccess(window.I18n.t('quotes.convertedToast', { number: policy.number }));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
