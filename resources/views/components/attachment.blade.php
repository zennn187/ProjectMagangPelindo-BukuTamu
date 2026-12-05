@props([
    'mode' => 'download', // 'upload' | 'download'
    'id' => null,
    'name' => 'file',
    'accept' => '',
    'required' => false,
    'title' => '',
    'subtitle' => '',
    'badge' => 'FILE',
    'buttonText' => 'Unduh',
    'buttonClass' => 'bg-slate-700 text-white hover:bg-slate-800',
])

@if($mode === 'upload')
    @php
        $inputId = $id ?: 'attachment-' . \Illuminate\Support\Str::random(6);
    @endphp
    <div
        x-data="{
            fileName: '',
            fileSize: '',
            onChange(e) {
                const file = e.target.files?.[0];
                if (!file) {
                    this.fileName = '';
                    this.fileSize = '';
                    return;
                }
                this.fileName = file.name;
                const kb = file.size / 1024;
                this.fileSize = kb >= 1024 ? (kb / 1024).toFixed(2) + ' MB' : Math.max(1, Math.round(kb)) + ' KB';
            },
            clear() {
                this.$refs.input.value = '';
                this.fileName = '';
                this.fileSize = '';
            }
        }"
        class="w-full"
    >
        <div class="flex items-center justify-between gap-3 rounded-xl border border-bank-light bg-bank-bg/60 p-3 transition-colors hover:border-bank-blue/40">
            <div class="flex min-w-0 items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-bank-light bg-white text-xs font-bold uppercase text-bank-navy" aria-hidden="true">
                    {{ $badge }}
                </div>
                <div class="min-w-0">
                    <p class="truncate text-sm font-medium text-bank-navy" x-text="fileName || @js($title ?: 'Pilih file untuk diunggah')"></p>
                    <p class="truncate text-xs text-slate-600" x-text="fileSize ? ('Ukuran: ' + fileSize) : @js($subtitle)"></p>
                </div>
            </div>
            <div class="flex shrink-0 items-center gap-2">
                <button
                    type="button"
                    x-show="fileName"
                    x-cloak
                    @click="clear()"
                    class="rounded-lg border border-bank-light bg-white px-2.5 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50"
                    aria-label="Hapus file terpilih"
                >Hapus</button>
                <label
                    for="{{ $inputId }}"
                    class="cursor-pointer rounded-lg border border-bank-light bg-white px-3 py-1.5 text-xs font-semibold text-bank-navy shadow-sm hover:bg-bank-light/40"
                >
                    <span x-text="fileName ? 'Ganti' : 'Pilih File'"></span>
                </label>
            </div>
        </div>
        <input
            id="{{ $inputId }}"
            x-ref="input"
            name="{{ $name }}"
            type="file"
            @if($accept) accept="{{ $accept }}" @endif
            @if($required) required @endif
            @change="onChange($event)"
            class="sr-only"
        >
    </div>
@else
    <div data-attachment-download data-state="idle" class="attachment-download relative inline-flex max-w-full">
        <div class="inline-flex max-w-full items-center justify-between gap-3 rounded-xl border border-bank-light bg-bank-bg/60 px-3.5 py-2.5">
            <div class="flex min-w-0 items-center gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-bank-light bg-white text-[11px] font-bold uppercase text-bank-navy" aria-hidden="true">
                    {{ $badge }}
                </div>
                <div class="min-w-0">
                    <p data-attachment-title class="truncate text-xs font-semibold text-bank-navy">{{ $title }}</p>
                    @if($subtitle)
                        <p data-attachment-description class="truncate text-[11px] text-slate-600">{{ $subtitle }}</p>
                    @endif
                    <span data-attachment-status class="sr-only" aria-live="polite"></span>
                </div>
            </div>
            <button data-attachment-button type="submit" class="inline-flex min-h-10 shrink-0 items-center justify-center gap-2 rounded-lg px-3.5 py-2 text-xs font-semibold transition-colors disabled:cursor-wait disabled:opacity-75 {{ $buttonClass }}">
                <svg data-attachment-spinner class="hidden h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                <span data-attachment-button-label>{{ $buttonText }}</span>
            </button>
        </div>
        <div data-attachment-progress hidden class="attachment-progress absolute inset-x-3 bottom-1 h-0.5 overflow-hidden rounded-full bg-bank-light" role="progressbar" aria-label="Progres unduh laporan" aria-valuemin="0" aria-valuemax="100">
            <span data-attachment-progress-fill class="attachment-progress-fill block h-full rounded-full bg-bank-blue"></span>
        </div>
    </div>
@endif
