@extends('layouts.app', [
    'seoTitle' => config('seo.home.title'),
    'seoDescription' => config('seo.home.description'),
    'seoCanonical' => route('home'),
    'seoType' => 'website',
    'seoImage' => config('brand.assets.logotype'),
    'seoImageAlt' => config('brand.alt.logotype'),
])

@section('content')
    @include('partials.sections.hero')
    @include('partials.sections.about')
    @include('partials.sections.experience')
    @include('partials.sections.projects')
    @include('partials.sections.technologies')
    @include('partials.sections.contact')
@endsection
