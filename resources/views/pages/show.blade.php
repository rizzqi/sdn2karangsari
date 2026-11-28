@extends('layouts.app')

@section('title', $page->title . ' - SDN 2 Karangsari')

@section('content')
<x-page-header
    :title="$page->title"
    eyebrow="Halaman Informasi"
    maxWidth="max-w-4xl"
    :breadcrumbs="[['label' => $page->title]]"
/>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    <div class="bg-white rounded-xl border border-blue-100 overflow-hidden p-6 sm:p-10">
        <div class="prose prose-slate prose-lg max-w-none text-slate-700 leading-relaxed">
            {!! $page->content !!}
        </div>
    </div>
</div>
@endsection
