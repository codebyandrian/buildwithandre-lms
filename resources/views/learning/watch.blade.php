@extends('layouts.app')
@section('title', 'Ruang Belajar — BuildWithAndre')
@section('hide_chrome', true)

@section('content')
<div class="bg-[#F5F7FA] min-h-screen">
    <div class="flex flex-col lg:flex-row min-h-screen">
        @include('learning.partials._watch-sidebar')

        <main class="flex-1 min-w-0 pb-16">
            <div id="lesson-container" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 sm:pt-8">
                <div class="bg-white p-10 rounded-[28px] border border-slate-200/70 text-center text-sm text-[#86868B] shadow-[0_4px_24px_rgba(0,0,0,0.02)]">
                    Memuat materi pembelajaran...
                </div>
            </div>
        </main>
    </div>
</div>
@endsection

@push('scripts')
    @include('learning.partials._watch-attachments')
    @include('learning.partials._watch-scripts')
@endpush