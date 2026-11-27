<x-layout.public :pageTitle="$pageTitle ?? null">
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8" x-data>
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('contact.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('contact.subtitle')"></p>
        </div>

        <div class="mt-10 grid gap-8 lg:grid-cols-3">
            {{-- Channels --}}
            <div class="space-y-4">
                @foreach (['phone' => ['phone', '0800 123 4567'], 'email' => ['mail', 'contato@segurosbrasil.com'], 'address' => ['map-pin', 'Av. Paulista, 1000 — São Paulo, SP']] as $key => $info)
                    <div class="surface-card flex items-start gap-4 rounded-2xl border p-5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"><x-icon name="{{ $info[0] }}" :size="20" /></span>
                        <div>
                            <p class="text-sm font-medium text-heading" x-text="$t('contact.channels.{{ $key }}')"></p>
                            <p class="mt-0.5 text-sm text-muted">{{ $info[1] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Form --}}
            <div class="surface-card rounded-2xl border p-6 lg:col-span-2"
                x-data="{
                    form: { name: '', email: '', subject: 'quote', message: '' },
                    errors: {},
                    submit() {
                        const err = {};
                        if (!this.form.name.trim()) err.name = $t('contact.errors.name');
                        if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(this.form.email)) err.email = $t('contact.errors.email');
                        if (this.form.message.trim().length < 10) err.message = $t('contact.errors.message');
                        this.errors = err;
                        if (Object.keys(err).length) return;
                        $store.ui.notifySuccess($t('contact.sentToast'));
                        this.form = { name: '', email: '', subject: 'quote', message: '' };
                    }
                }"
                @submit.prevent="submit()">
                <form class="space-y-5">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('contact.name')"></label>
                            <input x-model="form.name" class="h-11 w-full rounded-lg border bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" :class="errors.name ? 'border-error-500' : 'border-themed'" />
                            <p x-show="errors.name" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.name"></p>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('contact.email')"></label>
                            <input type="email" x-model="form.email" placeholder="seu@email.com" class="h-11 w-full rounded-lg border bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" :class="errors.email ? 'border-error-500' : 'border-themed'" />
                            <p x-show="errors.email" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.email"></p>
                        </div>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('contact.subject')"></label>
                        <select x-model="form.subject" class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900">
                            @foreach (['quote', 'claim', 'support', 'other'] as $s)
                                <option value="{{ $s }}" x-text="$t('contact.subjects.{{ $s }}')"></option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('contact.message')"></label>
                        <textarea x-model="form.message" rows="4" :placeholder="$t('contact.messagePlaceholder')" class="w-full rounded-lg border bg-gray-50 px-3 py-2.5 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" :class="errors.message ? 'border-error-500' : 'border-themed'"></textarea>
                        <p x-show="errors.message" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.message"></p>
                    </div>
                    <button type="submit" class="flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="send" :size="18" /> <span x-text="$t('contact.send')"></span>
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-layout.public>
