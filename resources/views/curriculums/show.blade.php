@extends('layouts.app')

@section('title', $curriculum->name . ' - Kurikulum - SDN 2 Karangsari')

@section('content')
<x-page-header
    :title="$curriculum->name"
    eyebrow="Kurikulum Sekolah"
    :subtitle="$curriculum->description"
    :breadcrumbs="[
        ['label' => 'Profil', 'url' => route('public.profile')],
        ['label' => 'Kurikulum', 'url' => route('public.curriculums.index')],
        ['label' => $curriculum->name],
    ]"
/>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            @if($curriculum->content)
                <div class="bg-white rounded-xl border border-blue-100 p-6 sm:p-8">
                    <h2 class="font-serif text-lg font-bold text-[#0B2A5B] pb-4 mb-5 border-b border-blue-100">Detail Kurikulum</h2>
                    <div class="text-slate-700 leading-relaxed text-sm sm:text-base whitespace-pre-line">{{ $curriculum->content }}</div>
                </div>
            @endif
        </div>

        <div class="space-y-5">
            @if(isset($otherCurriculums) && $otherCurriculums->count())
            <div class="bg-white rounded-xl border border-blue-100 p-5 sm:p-6">
                <h3 class="font-serif font-bold text-[#0B2A5B] text-base pb-3 mb-3 border-b border-blue-100">Kurikulum Lainnya</h3>
                <div class="space-y-1.5">
                    @foreach($otherCurriculums as $other)
                        <a href="{{ route('public.curriculums.show', $other->slug) }}" class="flex items-center gap-3 p-2.5 rounded-lg hover:bg-[#EEF4FF] transition-colors group">
                            <i class="fas fa-graduation-cap text-[#1E56B8] text-xs w-4 text-center"></i>
                            <span class="text-sm font-semibold text-[#0B2A5B] group-hover:text-[#1E56B8] transition-colors truncate">{{ $other->name }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="bg-[#EEF4FF] rounded-xl border border-blue-100 p-5">
                <h4 class="font-bold text-[#0B2A5B] text-sm mb-1.5">Informasi Kurikulum</h4>
                <p class="text-xs text-slate-600 leading-relaxed mb-3">
                    Kurikulum di SDN 2 Karangsari dirancang untuk mengembangkan potensi akademik dan karakter peserta didik secara menyeluruh.
                </p>
                <a href="{{ route('public.curriculums.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1E56B8] hover:text-[#0B2A5B]">
                    <span>Semua Program Kurikulum</span>
                    <i class="fas fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
