@extends('layouts.workshop')

@section('title', 'Usta xonasi')

@section('content')
<div
    x-data="workshop()"
    x-cloak
    class="min-h-dvh flex flex-col lg:flex-row"
>
    {{-- Main workshop area --}}
    <main class="flex-1 flex flex-col min-w-0 px-4 sm:px-6 py-5 pb-28 lg:pb-6 lg:pr-0">
        {{-- Header --}}
        <header class="flex items-center justify-between gap-3 mb-6">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-workshop-accent flex items-center justify-center shadow-lg shadow-yellow-500/20">
                    <svg class="w-7 h-7 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-workshop-text">UzTruck-Master</h1>
                    <p class="text-sm text-workshop-muted">Usta xonasi — diagnostika</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span
                    class="hidden sm:inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold border"
                    :class="isOnline && offlineReady
                        ? 'border-emerald-600/50 text-emerald-400 bg-emerald-950/40'
                        : (!isOnline && offlineReady
                            ? 'border-workshop-accent/50 text-workshop-accent bg-workshop-accent/10'
                            : 'border-workshop-border text-workshop-muted')"
                    x-text="offlineStatusLabel()"
                ></span>
                <button
                    type="button"
                    @click="sidebarOpen = !sidebarOpen"
                    class="tap-target flex items-center justify-center px-4 py-2 rounded-xl border-2 border-workshop-border text-workshop-accent font-semibold text-sm"
                    aria-label="Konvertor"
                >
                    MPa / °C
                </button>
            </div>
        </header>

        <p
            x-show="!isOnline || offlineReady"
            class="sm:hidden mb-4 text-center text-xs font-medium px-3 py-2 rounded-lg border border-workshop-border text-workshop-muted"
            x-text="offlineStatusLabel()"
        ></p>

        {{-- Repair card (result view) --}}
        <template x-if="selectedFault">
            <article class="workshop-card p-5 sm:p-6 mb-6 border-workshop-accent/40 ring-1 ring-workshop-accent/20">
                <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="px-3 py-1 rounded-lg bg-workshop-accent text-black font-bold text-lg" x-text="selectedFault.code"></span>
                            <span class="px-2 py-1 rounded-md bg-workshop-border text-workshop-muted text-xs font-medium" x-text="selectedFault.code_type"></span>
                            <span class="px-2 py-1 rounded-md bg-workshop-border text-workshop-muted text-xs" x-text="selectedFault.engine_model"></span>
                        </div>
                        <p class="text-workshop-muted text-sm mb-1">
                            <span x-text="brandLabel(selectedFault.brand)"></span>
                        </p>
                        <h2 class="text-xl sm:text-2xl font-bold text-workshop-text leading-snug" x-text="selectedFault.title_uz"></h2>
                    </div>
                    <button
                        type="button"
                        @click="clearSelection()"
                        class="tap-target px-4 py-2 rounded-xl border-2 border-workshop-border text-workshop-muted hover:text-workshop-text hover:border-workshop-accent transition text-sm font-medium"
                    >
                        ← Orqaga
                    </button>
                </div>

                <div class="mb-5 p-4 rounded-xl bg-black/40 border border-workshop-border">
                    <p class="text-xs uppercase tracking-wider text-workshop-accent font-semibold mb-1">Joylashuv</p>
                    <p class="text-workshop-text text-base" x-text="selectedFault.location_uz"></p>
                </div>

                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-workshop-accent">Ta'mirlash qadamlari</h3>
                    <span class="text-sm text-workshop-muted">
                        <span x-text="completedCount(selectedFault)"></span> / <span x-text="selectedFault.fix_steps_uz.length"></span>
                    </span>
                </div>

                <ul class="space-y-3" role="list">
                    <template x-for="(step, index) in selectedFault.fix_steps_uz" :key="index">
                        <li>
                            <label
                                class="flex gap-4 p-4 rounded-xl border-2 cursor-pointer transition tap-target min-h-[3.5rem] items-start"
                                :class="isStepChecked(selectedFault, index)
                                    ? 'border-workshop-accent/60 bg-workshop-accent/10'
                                    : 'border-workshop-border bg-workshop-surface hover:border-workshop-accent/40'"
                            >
                                <input
                                    type="checkbox"
                                    class="mt-1 w-6 h-6 shrink-0 rounded border-2 border-workshop-border bg-workshop-bg text-workshop-accent focus:ring-workshop-accent focus:ring-offset-workshop-bg"
                                    :checked="isStepChecked(selectedFault, index)"
                                    @change="toggleStep(selectedFault, index)"
                                >
                                <span
                                    class="text-base leading-relaxed flex-1"
                                    :class="isStepChecked(selectedFault, index) ? 'text-workshop-muted line-through' : 'text-workshop-text'"
                                    x-text="step"
                                ></span>
                            </label>
                        </li>
                    </template>
                </ul>

                <div class="mt-6 pt-5 border-t border-workshop-border flex flex-col sm:flex-row gap-3">
                    <button
                        type="button"
                        @click="openTelegramReport()"
                        class="tap-target flex-1 flex items-center justify-center gap-2 px-5 py-4 rounded-xl bg-[#2AABEE] hover:bg-[#229ED9] text-white font-bold text-base transition shadow-lg shadow-sky-900/30"
                    >
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69.01-.03.01-.14-.07-.2-.08-.06-.2-.04-.28-.02-.12.02-1.96 1.25-5.54 3.67-.52.36-1 .53-1.42.52-.47-.01-1.37-.26-2.03-.48-.82-.27-1.47-.42-1.42-.88.03-.24.37-.49 1.03-.74 4.04-1.76 6.73-2.92 8.08-3.49 3.85-1.61 4.65-1.89 5.17-1.9.11 0 .37.03.53.17.14.12.18.28.16.45z"/>
                        </svg>
                        Telegramga yuborish
                    </button>
                </div>
            </article>
        </template>

        {{-- Telegram report modal --}}
        <div
            x-show="showTelegramModal"
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4 bg-black/80"
            @keydown.escape.window="closeTelegramModal()"
        >
            <div
                x-show="showTelegramModal"
                x-transition
                @click.outside="closeTelegramModal()"
                class="workshop-card w-full max-w-lg p-5 sm:p-6 max-h-[85vh] flex flex-col"
                role="dialog"
                aria-labelledby="telegram-modal-title"
            >
                <h2 id="telegram-modal-title" class="text-lg font-bold text-workshop-accent mb-2">Telegram hisoboti</h2>
                <p class="text-sm text-workshop-muted mb-4">Egasiga yuborish uchun matnni nusxalang yoki Telegram orqali ulashing.</p>
                <textarea
                    id="telegram-report-text"
                    readonly
                    rows="14"
                    class="workshop-input text-sm font-mono flex-1 min-h-[12rem] resize-none mb-4"
                    x-model="telegramReport"
                ></textarea>
                <div class="flex flex-col sm:flex-row gap-3">
                    <button
                        type="button"
                        @click="copyTelegramReport()"
                        class="tap-target flex-1 px-4 py-3 rounded-xl border-2 border-workshop-accent text-workshop-accent font-bold hover:bg-workshop-accent/10 transition"
                        x-text="telegramCopied ? 'Nusxalandi ✓' : 'Nusxalash'"
                    ></button>
                    <button
                        type="button"
                        @click="shareTelegramReport()"
                        class="tap-target flex-1 px-4 py-3 rounded-xl bg-[#2AABEE] text-white font-bold hover:bg-[#229ED9] transition"
                    >
                        Telegramda ulashish
                    </button>
                    <button
                        type="button"
                        @click="closeTelegramModal()"
                        class="tap-target px-4 py-3 rounded-xl border border-workshop-border text-workshop-muted font-medium"
                    >
                        Yopish
                    </button>
                </div>
            </div>
        </div>

        {{-- Home: brands + search (hidden when repair card open) --}}
        <template x-if="!selectedFault">
            <div>
                {{-- Brand grid --}}
                <section class="mb-8" aria-label="Brendlar">
                    <h2 class="text-sm font-semibold uppercase tracking-wider text-workshop-muted mb-3">Brendni tanlang</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
                        <template x-for="brand in brands" :key="brand.id">
                            <button
                                type="button"
                                @click="selectBrand(brand.id)"
                                class="tap-target relative overflow-hidden rounded-2xl p-4 sm:p-5 text-left border-2 transition-all min-h-[5.5rem] sm:min-h-[6.5rem] shadow-lg"
                                :class="selectedBrand === brand.id
                                    ? 'border-workshop-accent ring-2 ring-workshop-accent scale-[1.02]'
                                    : 'border-workshop-border hover:border-workshop-accent/50'"
                            >
                                <div
                                    class="absolute inset-0 bg-gradient-to-br opacity-90"
                                    :class="brand.color"
                                ></div>
                                <div class="relative z-10">
                                    <span class="block text-lg sm:text-xl font-black text-white tracking-wide" x-text="brand.label"></span>
                                    <span class="block text-xs sm:text-sm text-white/80 mt-0.5" x-text="brand.sub"></span>
                                    <span
                                        x-show="brand.universal"
                                        class="inline-block mt-2 px-2 py-0.5 rounded bg-black/30 text-[10px] font-bold uppercase text-workshop-accent"
                                    >Universal</span>
                                </div>
                            </button>
                        </template>
                    </div>
                    <p x-show="selectedBrand" class="mt-3 text-sm text-workshop-accent font-medium">
                        Filtr: <span x-text="brandLabel(selectedBrand)"></span>
                        <button type="button" @click="selectedBrand = null" class="ml-2 underline text-workshop-muted">Tozalash</button>
                    </p>
                </section>

                {{-- Search --}}
                <section class="max-w-3xl mx-auto w-full" aria-label="Qidiruv">
                    <label for="diagnostic-search" class="sr-only">Xato kodi qidirish</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                            <svg class="w-6 h-6 text-workshop-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input
                            id="diagnostic-search"
                            type="search"
                            inputmode="search"
                            autocomplete="off"
                            placeholder="Kod kiriting: 141, P0101, 639-9..."
                            class="workshop-input text-lg sm:text-2xl py-5 sm:py-6 pl-14 pr-5 text-center sm:text-left font-semibold"
                            x-model="query"
                            @input="onQueryInput()"
                            @focus="query.length >= 1 && (showDropdown = true)"
                            @keydown.escape="showDropdown = false"
                        >
                        <div
                            x-show="loading"
                            class="absolute inset-y-0 right-0 pr-5 flex items-center"
                        >
                            <svg class="animate-spin h-6 w-6 text-workshop-accent" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                        </div>
                    </div>

                    {{-- Live results dropdown --}}
                    <div
                        x-show="showDropdown && (results.length > 0 || (query.length >= 1 && !loading))"
                        x-transition
                        class="workshop-card mt-2 max-h-[min(24rem,50vh)] overflow-y-auto z-20"
                        @click.outside="showDropdown = false"
                    >
                        <template x-if="results.length === 0 && !loading && query.length >= 1">
                            <p class="p-5 text-center text-workshop-muted">Natija topilmadi. Boshqa kod yoki brendsiz qidiring.</p>
                        </template>
                        <ul class="divide-y divide-workshop-border">
                            <template x-for="item in results" :key="item.id">
                                <li>
                                    <button
                                        type="button"
                                        @click="selectResult(item)"
                                        class="tap-target w-full text-left px-5 py-4 hover:bg-workshop-accent/10 transition flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1"
                                    >
                                        <div>
                                            <span class="font-bold text-workshop-accent text-lg" x-text="item.code"></span>
                                            <span class="text-workshop-muted text-sm ml-2" x-text="item.brand"></span>
                                            <p class="text-workshop-text mt-0.5 line-clamp-1" x-text="item.title_uz"></p>
                                        </div>
                                        <span class="text-xs text-workshop-muted shrink-0" x-text="item.code_type + ' · ' + item.engine_model"></span>
                                    </button>
                                </li>
                            </template>
                        </ul>
                    </div>

                    <p class="text-center text-workshop-muted text-sm mt-4">
                        Masalan: <kbd class="px-1.5 py-0.5 rounded bg-workshop-surface border border-workshop-border">141</kbd>
                        → <kbd class="px-1.5 py-0.5 rounded bg-workshop-surface border border-workshop-border">1-4-1</kbd>
                    </p>
                </section>
            </div>
        </template>
    </main>

    {{-- Unit converter sidebar --}}
    <aside
        class="lg:w-80 shrink-0 border-t lg:border-t-0 lg:border-l border-workshop-border bg-workshop-surface
            fixed lg:sticky bottom-0 lg:top-0 lg:h-dvh left-0 right-0 lg:left-auto z-30
            transition-transform duration-300 ease-out"
        :class="sidebarOpen ? 'translate-y-0' : 'translate-y-full lg:translate-y-0'"
        aria-label="Konvertor"
    >
        <div class="p-5 h-full overflow-y-auto max-h-[45vh] lg:max-h-none">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-lg font-bold text-workshop-accent">Konvertor</h2>
                <button
                    type="button"
                    @click="sidebarOpen = false"
                    class="tap-target lg:hidden text-workshop-muted p-2"
                    aria-label="Yopish"
                >✕</button>
            </div>

            <div class="space-y-6">
                <div class="workshop-card p-4 border-workshop-border">
                    <h3 class="text-sm font-semibold text-workshop-text mb-3">MPa → Bar</h3>
                    <label class="block text-xs text-workshop-muted mb-1">MPa (Xitoy standarti)</label>
                    <input
                        type="number"
                        step="0.01"
                        inputmode="decimal"
                        placeholder="0.25"
                        class="workshop-input py-3 px-4 text-lg mb-3"
                        x-model="mpa"
                    >
                    <div class="flex items-baseline justify-between p-3 rounded-xl bg-black/50 border border-workshop-border">
                        <span class="text-workshop-muted text-sm">Bar</span>
                        <span class="text-2xl font-bold text-workshop-accent" x-text="barFromMpa"></span>
                    </div>
                    <p class="text-[11px] text-workshop-muted mt-2">1 MPa = 10 bar (rampa bosimi)</p>
                </div>

                <div class="workshop-card p-4 border-workshop-border">
                    <h3 class="text-sm font-semibold text-workshop-text mb-3">°C → °F</h3>
                    <label class="block text-xs text-workshop-muted mb-1">Selsiy (harorat)</label>
                    <input
                        type="number"
                        step="0.1"
                        inputmode="decimal"
                        placeholder="90"
                        class="workshop-input py-3 px-4 text-lg mb-3"
                        x-model="celsius"
                    >
                    <div class="flex items-baseline justify-between p-3 rounded-xl bg-black/50 border border-workshop-border">
                        <span class="text-workshop-muted text-sm">Farengeyt</span>
                        <span class="text-2xl font-bold text-workshop-accent" x-text="fahrenheitFromCelsius"></span>
                    </div>
                    <p class="text-[11px] text-workshop-muted mt-2">Antifriz / EGR harorati uchun</p>
                </div>
            </div>
        </div>
    </aside>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection
