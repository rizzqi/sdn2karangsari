@props([
    'title',
    'subtitle' => null,
    'eyebrow' => null,
    'breadcrumbs' => [],
    'centered' => false,
    'maxWidth' => 'max-w-7xl',
])

<div class="bg-[#EEF4FF] border-b border-blue-100 pt-20 sm:pt-24 pb-10 sm:pb-12">
    <div class="{{ $maxWidth }} mx-auto px-4 sm:px-6 lg:px-8 {{ $centered ? 'text-center' : '' }}">
        @if(!empty($breadcrumbs))
            @include('partials.hero-breadcrumb', ['centered' => $centered, 'items' => $breadcrumbs])
        @endif

        <div class="{{ $centered ? 'max-w-2xl mx-auto' : 'max-w-3xl' }}">
            @if($eyebrow)
                <p class="text-xs font-semibold uppercase tracking-wider text-[#1E56B8] mb-2">
                    {{ $eyebrow }}
                </p>
            @endif

            <h1 class="font-round text-2xl sm:text-3xl lg:text-[36px] font-bold text-[#0B2A5B] leading-[1.3]">
                {{ $title }}
            </h1>

            @if($subtitle)
                <p class="text-slate-600 mt-2.5 text-sm sm:text-[15px] leading-relaxed">
                    {{ $subtitle }}
                </p>
            @endif

            {{ $slot }}
        </div>
    </div>
</div>
