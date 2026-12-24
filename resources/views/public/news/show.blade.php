@extends('layouts.app')

@section('head')
    @php
        $shareImage = $news->foto_utama
            ? route('news.og-image', $news->slug) . '?v=' . ($news->updated_at?->timestamp ?? 1)
            : asset('images/default-news.jpg');
    @endphp
    <x-seo :title="$news->judul"
            :description="$news->ringkasan ?? Str::limit(strip_tags($news->isi), 160)"
            :image="$shareImage"
            type="article"/>
@endsection

@section('content')
<article class="max-w-3xl mx-auto px-4 py-10">
    {{-- Breadcrumb --}}
    <nav class="text-sm text-gray-500 mb-6 flex flex-wrap gap-1 items-center">
        <a href="{{ route('home') }}" class="hover:text-village-primary">Beranda</a>
        <span>/</span>
        <a href="{{ route('news.index') }}" class="hover:text-village-primary">Berita</a>
        @if($news->category)
        <span>/</span>
        <a href="{{ route('news.index', ['kategori' => $news->category->slug]) }}"
           class="hover:text-village-primary">{{ $news->category->nama }}</a>
        @endif
        <span>/</span>
        <span class="text-gray-700 line-clamp-1">{{ $news->judul }}</span>
    </nav>

    {{-- Header --}}
    <header class="mb-8">
        @if($news->category)
        <span class="inline-flex px-3 py-1 bg-village-accent/20 text-village-primary rounded-full text-sm font-medium mb-3">
            {{ $news->category->nama }}
        </span>
        @endif
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 leading-snug mb-4">{{ $news->judul }}</h1>
        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500">
            @if($news->author)
            <span class="flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                {{ $news->author->name }}
            </span>
            @endif
            @if($news->published_at)
            <span class="flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                {{ $news->published_at->translatedFormat('d F Y') }}
            </span>
            @endif
            <span class="flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                {{ number_format($news->views) }} dibaca
            </span>
        </div>
    </header>

    {{-- Featured Image --}}
    @if($news->foto_utama)
    <figure class="mb-8 rounded-2xl overflow-hidden">
        <img src="{{ Storage::url($news->foto_utama) }}" alt="{{ $news->judul }}"
             onerror="this.onerror=null; this.src='{{ asset('images/default-news.jpg') }}';"
             class="w-full object-cover max-h-[480px]">
    </figure>
    @endif

    {{-- Content --}}
    <div class="prose prose-lg prose-headings:text-village-primary max-w-none prose-desa">
        {!! \App\Helpers\HtmlSanitizer::clean($news->isi) !!}
    </div>

    {{-- Tombol Bagikan Berita --}}
    @php
        $shareUrl = url()->current();
        $shareTitle = $news->judul;
        $shareText = $shareTitle . "\n" . $shareUrl;
    @endphp
    <div class="mt-10 p-5 rounded-2xl bg-gray-50 border border-gray-200/80" x-data="{
        copied: false,
        canNativeShare: typeof navigator !== 'undefined' && !!navigator.share,
        copyLink() {
            const url = @js($shareUrl);
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(url).then(() => {
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2000);
                });
            } else {
                const ta = document.createElement('textarea');
                ta.value = url;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
                this.copied = true;
                setTimeout(() => this.copied = false, 2000);
            }
        },
        nativeShare() {
            if (navigator.share) {
                navigator.share({
                    title: @js($shareTitle),
                    text: @js($shareTitle),
                    url: @js($shareUrl),
                }).catch(() => {});
            }
        }
    }">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-sm font-bold text-gray-900">Bagikan Berita Ini</p>
                <p class="text-xs text-gray-500 mt-0.5">Sebarkan informasi ini kepada warga lainnya.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="https://wa.me/?text={{ urlencode($shareText) }}"
                   target="_blank" rel="noopener noreferrer"
                   style="background-color: #059669; color: #ffffff;"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl hover:opacity-90 text-xs font-semibold transition-opacity shadow-sm">
                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                    <span>WhatsApp</span>
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}"
                   target="_blank" rel="noopener noreferrer"
                   style="background-color: #1877F2; color: #ffffff;"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl hover:opacity-90 text-xs font-semibold transition-opacity shadow-sm">
                    <i data-lucide="facebook" class="w-4 h-4"></i>
                    <span>Facebook</span>
                </a>
                <a href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode($shareTitle) }}"
                   target="_blank" rel="noopener noreferrer"
                   style="background-color: #111827; color: #ffffff;"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl hover:opacity-90 text-xs font-semibold transition-opacity shadow-sm">
                    <i data-lucide="share-2" class="w-4 h-4"></i>
                    <span>X</span>
                </a>
                <a href="https://t.me/share/url?url={{ urlencode($shareUrl) }}&text={{ urlencode($shareTitle) }}"
                   target="_blank" rel="noopener noreferrer"
                   style="background-color: #0088cc; color: #ffffff;"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl hover:opacity-90 text-xs font-semibold transition-opacity shadow-sm">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    <span>Telegram</span>
                </a>
                <button type="button" @click="copyLink()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-gray-100 border border-gray-300 text-gray-800 text-xs font-semibold transition-colors shadow-sm">
                    <i data-lucide="link" class="w-4 h-4" x-show="!copied"></i>
                    <i data-lucide="check" class="w-4 h-4 text-emerald-600" x-show="copied" style="display: none;"></i>
                    <span x-text="copied ? 'Tersalin!' : 'Salin Link'">Salin Link</span>
                </button>
                <button type="button" x-show="canNativeShare" @click="nativeShare()" style="display: none;"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-village-primary hover:bg-village-secondary text-white text-xs font-semibold transition-colors shadow-sm">
                    <i data-lucide="share" class="w-4 h-4"></i>
                    <span>Lainnya</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Tags / related --}}
    <div class="mt-10 pt-6 border-t border-gray-100">
        <a href="{{ route('news.index') }}"
           class="inline-flex items-center gap-2 text-village-primary hover:text-village-secondary font-medium text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke Daftar Berita
        </a>
    </div>

    {{-- Related News --}}
    @if($relatedNews->count())
    <section class="mt-12">
        <h2 class="text-xl font-bold text-gray-900 mb-5">Berita Terkait</h2>
        <div class="grid sm:grid-cols-2 gap-5">
            @foreach($relatedNews as $r)
            <a href="{{ route('news.show', $r->slug) }}"
               class="flex gap-4 bg-white rounded-xl border border-gray-100 p-4 hover:shadow-sm transition-shadow group">
                @if($r->foto_utama)
                <img src="{{ Storage::url($r->foto_utama) }}" alt="{{ $r->judul }}"
                     onerror="this.onerror=null; this.src='{{ asset('images/default-news.jpg') }}';"
                     loading="lazy"
                     class="w-20 h-20 object-cover rounded-lg flex-shrink-0">
                @endif
                <div>
                    <h3 class="text-sm font-semibold text-gray-800 group-hover:text-village-primary line-clamp-2 leading-snug">{{ $r->judul }}</h3>
                    <p class="text-xs text-gray-400 mt-1">{{ $r->published_at?->format('d M Y') }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif
</article>
@endsection
