<x-layout.public :pageTitle="$pageTitle ?? null">
    <section class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8"
        x-data="{
            init() {
                const pre = new URLSearchParams(location.search).get('produto');
                if (pre) $store.quoteDraft.update({ product: pre });
            },
            get d() { return $store.quoteDraft.draft; },
            compute() {
                const v = $store.quoteDraft.compute();
                if (v) $store.ui.notifySuccess($t('quote.savedToast'));
            },
            save() {
                const d = this.d;
                if (!d.estimate) return;
                $store.insurance.createQuote({
                    product: d.product,
                    clientId: null,
                    leadName: d.name || $t('quote.anonymousLead'),
                    leadEmail: d.email || '',
                    estimatedPremium: d.estimate,
                    insuredAmount: d.insuredAmount,
                    summary: $t('products.names.' + d.product),
                });
                $store.ui.notifySuccess($t('quote.savedToast'));
            }
        }">
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('quote.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('quote.subtitle')"></p>
        </div>

        <div class="mt-10 grid gap-8 lg:grid-cols-5">
            {{-- Form --}}
            <div class="surface-card rounded-2xl border p-6 lg:col-span-3">
                <div class="space-y-5">
                    {{-- Product --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('quote.productLabel')"></label>
                        <div class="grid grid-cols-3 gap-2 sm:grid-cols-5">
                            @foreach (['auto', 'vida', 'residencial', 'saude', 'viagem'] as $slug)
                                <button type="button" @click="$store.quoteDraft.update({ product: '{{ $slug }}' })"
                                    class="flex flex-col items-center gap-1.5 rounded-xl border p-3 text-xs font-medium transition"
                                    :class="d.product === '{{ $slug }}' ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400' : 'border-themed text-body hover:border-brand-300'">
                                    <x-icon name="{{ ['auto'=>'car','vida'=>'shield-check','residencial'=>'home','saude'=>'heart-pulse','viagem'=>'plane'][$slug] }}" :size="20" />
                                    <span x-text="$t('products.names.{{ $slug }}')"></span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Age --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading"><span x-text="$t('quote.ageLabel')"></span>: <span class="font-bold text-brand-600" x-text="d.age"></span></label>
                        <input type="range" min="18" max="80" :value="d.age" @input="$store.quoteDraft.update({ age: +$event.target.value })" class="w-full accent-brand-500" />
                    </div>

                    {{-- Insured amount --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('quote.insuredLabel.' + d.product)"></label>
                        <input type="number" min="0" step="1000" :value="d.insuredAmount" @input="$store.quoteDraft.update({ insuredAmount: +$event.target.value })"
                            class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                    </div>

                    {{-- Tier --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('quote.tierLabel')"></label>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach (['basico', 'intermediario', 'completo'] as $tier)
                                <button type="button" @click="$store.quoteDraft.update({ tier: '{{ $tier }}' })"
                                    class="rounded-lg border px-3 py-2.5 text-sm font-medium transition"
                                    :class="d.tier === '{{ $tier }}' ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400' : 'border-themed text-body hover:border-brand-300'"
                                    x-text="$t('quote.tiers.{{ $tier }}')"></button>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('quote.nameLabel')"></label>
                            <input type="text" :value="d.name" @input="$store.quoteDraft.update({ name: $event.target.value })" :placeholder="$t('quote.namePlaceholder')"
                                class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('quote.emailLabel')"></label>
                            <input type="email" :value="d.email" @input="$store.quoteDraft.update({ email: $event.target.value })" placeholder="seu@email.com"
                                class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                        </div>
                    </div>

                    <button type="button" @click="compute()" class="flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="activity" :size="18" /> <span x-text="$t('quote.computeCta')"></span>
                    </button>
                </div>
            </div>

            {{-- Result --}}
            <div class="lg:col-span-2">
                <div class="surface-card sticky top-24 rounded-2xl border p-6">
                    <template x-if="!d.estimate">
                        <div class="flex flex-col items-center py-10 text-center">
                            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="file-text" :size="26" /></span>
                            <p class="mt-4 text-sm text-muted" x-text="$t('quote.emptyResult')"></p>
                        </div>
                    </template>
                    <template x-if="d.estimate">
                        <div>
                            <p class="text-sm text-muted" x-text="$t('quote.estimateLabel')"></p>
                            <p class="mt-1 text-3xl font-bold text-heading"><span x-text="$currency(d.estimate / 12)"></span><span class="text-base font-normal text-muted" x-text="$t('common.perMonth')"></span></p>
                            <p class="mt-1 text-sm text-muted" x-text="$t('quote.orYear', { value: $currency(d.estimate) })"></p>
                            <div class="mt-5 space-y-2">
                                <button type="button" @click="save()" class="flex h-11 w-full items-center justify-center rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('quote.saveCta')"></button>
                                <a href="{{ route('contact') }}" class="flex h-11 w-full items-center justify-center rounded-lg border border-themed text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('quote.talkCta')"></a>
                            </div>
                            <p class="mt-4 text-xs text-muted" x-text="$t('quote.disclaimer')"></p>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </section>
</x-layout.public>
