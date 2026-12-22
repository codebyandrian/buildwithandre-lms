@extends('layouts.app')
@section('title', 'BuildWithAndre — Belajar Coding Terstruktur & Raih Sertifikat Resmi')

@section('content')
    @include('home.sections.hero')
    @include('home.sections.features')
    @include('home.sections.steps')
    @include('home.sections.featured-courses')
    @include('home.sections.cta')
@endsection