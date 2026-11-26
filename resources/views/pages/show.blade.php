@extends('layouts.app')

@section('title', $page->title . ' - SDN 2 Karangsari')

@section('content')
<div class="animated-bg text-white py-20 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="dots-pattern absolute inset-0"></div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        @include('partials.hero-breadcrumb', ['items' => [['label' => $page->title]]])
        <div>
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/20 px-4 py-2 rounded-full text-sm font-medium mb-6">
                <div class="h-2 w-2 bg-sky-400 rounded-full animate-pulse"></div>
                Halaman Informasi
            </div>
            <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight leading-tight">{{ $page->title }}</h1>
        </div>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-3xl border border-gray-100/80 overflow-hidden glow-blue">
        <div class="p-8 md:p-12">
            <div class="prose prose-sky prose-lg max-w-none text-gray-700 leading-relaxed">
                {!! $page->content !!}
            </div>
        </div>
    </div>
</div>
@endsection
