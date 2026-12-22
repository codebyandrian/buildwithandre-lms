@extends('layouts.mentor')
@section('title', 'Mentor Studio — BuildWithAndre')

@section('content')
    @include('mentor.partials.tab-overview')
    @include('mentor.partials.tab-courses')
    @include('mentor.partials.tab-course-form')
    @include('mentor.partials.tab-curriculum')
    @include('mentor.partials.tab-section-form')
    @include('mentor.partials.tab-students')
    @include('mentor.partials.tab-lesson-form')
@endsection

@include('mentor.partials.script-core')
@include('mentor.partials.script-courses')
@include('mentor.partials.script-curriculum')
@include('mentor.partials.script-students')