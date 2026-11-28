@props([])
@php
    $centered = $centered ?? false;
    $items = $items ?? [];
@endphp
<nav class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-3.5 flex-wrap {{ $centered ? 'justify-center' : '' }}" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" class="text-[#1E56B8] hover:text-[#0B2A5B] transition-colors">
        Beranda
    </a>
    @foreach($items as $item)
        <span class="text-slate-400 select-none" aria-hidden="true">/</span>
        @if(!empty($item['url']) && !$loop->last)
            <a href="{{ $item['url'] }}" class="text-[#1E56B8] hover:text-[#0B2A5B] transition-colors">
                {{ $item['label'] }}
            </a>
        @else
            <span class="text-[#0B2A5B] font-semibold truncate max-w-[240px] sm:max-w-md" aria-current="page">
                {{ $item['label'] }}
            </span>
        @endif
    @endforeach
</nav>
