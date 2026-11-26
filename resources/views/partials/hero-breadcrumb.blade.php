@props([])
@php
    $centered = $centered ?? false;
    $items = $items ?? [];
@endphp
<nav class="flex items-center gap-2 text-xs font-semibold text-sky-100/85 mb-5 flex-wrap {{ $centered ? 'justify-center' : '' }}" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 px-2 py-1 -ml-2 rounded-lg hover:text-white hover:bg-white/10 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-300">
        <i class="fas fa-home text-[11px] text-sky-300"></i>
        <span>Beranda</span>
    </a>
    @foreach($items as $item)
        <span class="text-sky-200/45 select-none" aria-hidden="true">/</span>
        @if(!empty($item['url']) && !$loop->last)
            <a href="{{ $item['url'] }}" class="px-2 py-1 rounded-lg hover:text-white hover:bg-white/10 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-300">
                {{ $item['label'] }}
            </a>
        @else
            <span class="px-2 py-1 rounded-lg bg-white/10 border border-white/15 text-white font-bold truncate max-w-[220px] sm:max-w-md" aria-current="page">
                {{ $item['label'] }}
            </span>
        @endif
    @endforeach
</nav>
