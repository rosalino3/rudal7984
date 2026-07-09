@extends('layouts.frontend')

@section('content')
    {{-- Hanya tampilkan Hero dan Latest Results --}}
    @include('sections.home.hero')
    @include('sections.home.next-draw')
    @include('sections.home.latest-results')
@endsection
