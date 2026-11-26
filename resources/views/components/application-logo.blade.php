@php
    $profile = \App\Models\SchoolProfile::instance();
@endphp

@if($profile->logo)
    <img src="{{ asset('storage/' . $profile->logo) }}" alt="Logo {{ $profile->name }}" {{ $attributes->merge(['class' => 'rounded-2xl object-cover shadow-lg shadow-blue-500/30']) }}>
@else
    <div {{ $attributes->merge(['class' => 'bg-gradient-to-br from-sky-500 via-blue-600 to-indigo-700 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-blue-500/30']) }}>
        <i class="fas fa-graduation-cap text-2xl"></i>
    </div>
@endif

