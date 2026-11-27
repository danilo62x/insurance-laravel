<x-layout.app :pageTitle="$pageTitle ?? null">
    <x-app.page-header title="settings.title" subtitle="settings.subtitle" />

    <div x-data="{
        tab: 'profile',
        products: { auto: true, vida: true, residencial: true, saude: true, viagem: true },
        notifs: { newQuotes: true, claimUpdates: true, renewals: true, marketing: false },
        brokerage: { name: 'Seguros Brasil Corretora', susep: '204-1', phone: '0800 123 4567' },
        save() { $store.ui.notifySuccess($t('settings.savedToast')); }
    }">
        <div class="grid gap-6 lg:grid-cols-[220px_1fr]">
            {{-- Tabs --}}
            <nav class="surface-card flex gap-1 overflow-x-auto rounded-2xl border p-2 lg:flex-col">
                @foreach (['profile', 'brokerage', 'products', 'notifications'] as $t)
                    <button type="button" @click="tab = '{{ $t }}'"
                        class="flex items-center gap-2 rounded-lg px-3 py-2 text-left text-sm font-medium transition"
                        :class="tab === '{{ $t }}' ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400' : 'text-body hover:bg-gray-50 dark:hover:bg-gray-800'"
                        x-text="$t('settings.tabs.{{ $t }}')"></button>
                @endforeach
            </nav>

            <div class="surface-card rounded-2xl border p-6">
                {{-- Profile --}}
                <div x-show="tab === 'profile'" class="space-y-5">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('settings.profile.name')"></label>
                            <input :value="$store.auth.user?.name || ''" @input="$store.auth.updateProfile({ name: $event.target.value })" class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body focus-ring dark:bg-gray-900" />
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('settings.profile.email')"></label>
                            <input :value="$store.auth.user?.email || ''" @input="$store.auth.updateProfile({ email: $event.target.value })" class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body focus-ring dark:bg-gray-900" />
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('settings.profile.role')"></label>
                            <input :value="$store.auth.user?.role || ''" @input="$store.auth.updateProfile({ role: $event.target.value })" class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body focus-ring dark:bg-gray-900" />
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('settings.profile.language')"></label>
                            <select :value="$store.ui.lang" @change="$store.ui.setLang($event.target.value)" class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body focus-ring dark:bg-gray-900">
                                <template x-for="l in $store.ui.languages" :key="l.code">
                                    <option :value="l.code" x-text="l.label"></option>
                                </template>
                            </select>
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-xl border border-themed p-4">
                        <div>
                            <p class="text-sm font-medium text-heading" x-text="$t('settings.profile.darkMode')"></p>
                            <p class="text-xs text-muted" x-text="$t('settings.profile.darkModeHint')"></p>
                        </div>
                        <button type="button" @click="$store.ui.toggleDarkMode()" class="relative h-6 w-11 rounded-full transition" :class="$store.ui.darkMode ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'">
                            <span class="absolute top-0.5 left-0.5 h-5 w-5 rounded-full bg-white transition" :class="$store.ui.darkMode ? 'translate-x-5' : ''"></span>
                        </button>
                    </div>
                    <button type="button" @click="save()" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
                </div>

                {{-- Brokerage --}}
                <div x-show="tab === 'brokerage'" x-cloak class="space-y-5">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('settings.brokerage.name')"></label>
                            <input x-model="brokerage.name" class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body focus-ring dark:bg-gray-900" />
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('settings.brokerage.susep')"></label>
                            <input x-model="brokerage.susep" class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body focus-ring dark:bg-gray-900" />
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('settings.brokerage.phone')"></label>
                            <input x-model="brokerage.phone" class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body focus-ring dark:bg-gray-900" />
                        </div>
                    </div>
                    <button type="button" @click="save()" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
                </div>

                {{-- Products --}}
                <div x-show="tab === 'products'" x-cloak class="space-y-4">
                    <p class="text-sm text-muted" x-text="$t('settings.products.hint')"></p>
                    @foreach (['auto', 'vida', 'residencial', 'saude', 'viagem'] as $slug)
                        <div class="flex items-center justify-between rounded-xl border border-themed p-4">
                            <span class="flex items-center gap-3">
                                <x-ins.product-icon :type="$slug" :size="20" box="h-10 w-10" />
                                <span class="text-sm font-medium text-heading" x-text="$t('products.names.{{ $slug }}')"></span>
                            </span>
                            <button type="button" @click="products.{{ $slug }} = !products.{{ $slug }}" class="relative h-6 w-11 rounded-full transition" :class="products.{{ $slug }} ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'">
                                <span class="absolute top-0.5 left-0.5 h-5 w-5 rounded-full bg-white transition" :class="products.{{ $slug }} ? 'translate-x-5' : ''"></span>
                            </button>
                        </div>
                    @endforeach
                    <button type="button" @click="save()" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
                </div>

                {{-- Notifications --}}
                <div x-show="tab === 'notifications'" x-cloak class="space-y-4">
                    @foreach (['newQuotes', 'claimUpdates', 'renewals', 'marketing'] as $n)
                        <div class="flex items-center justify-between rounded-xl border border-themed p-4">
                            <div>
                                <p class="text-sm font-medium text-heading" x-text="$t('settings.notifications.{{ $n }}.title')"></p>
                                <p class="text-xs text-muted" x-text="$t('settings.notifications.{{ $n }}.desc')"></p>
                            </div>
                            <button type="button" @click="notifs.{{ $n }} = !notifs.{{ $n }}" class="relative h-6 w-11 rounded-full transition" :class="notifs.{{ $n }} ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'">
                                <span class="absolute top-0.5 left-0.5 h-5 w-5 rounded-full bg-white transition" :class="notifs.{{ $n }} ? 'translate-x-5' : ''"></span>
                            </button>
                        </div>
                    @endforeach
                    <button type="button" @click="save()" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
                </div>
            </div>
        </div>
    </div>
</x-layout.app>
