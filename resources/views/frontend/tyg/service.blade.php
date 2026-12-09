{{-- Shared TYG service landing page (Branding / Development). Content: App\Support\TygServicePages --}}
@extends('frontend.tyg.layout')
@section('title', $page['title'])
@section('meta_description', $page['meta'])
@section('body_class', 'page-service page-'.$page['key'])

@section('content')
@php($img = fn ($f) => asset('frontend/tyg/'.$f))

@include('frontend.tyg.partials.hero', $page['hero'])

{{-- ============ WHY IT MATTERS ============ --}}
<section class="tyg-why">
    <img src="{{ $img('torn.png') }}" alt="" class="tyg-torn tyg-torn--l tyg-torn--l-wide" aria-hidden="true"><img src="{{ $img('torn.png') }}" alt="" class="tyg-torn tyg-torn--r" aria-hidden="true">
    <div class="tyg-container tyg-center">
        <h2 class="tyg-display tyg-display--md" data-split>{!! $page['why']['heading'] !!}</h2>
        <p class="tyg-lead tyg-lead--wide" data-reveal>{{ $page['why']['lead'] }}</p>
    </div>
    <div class="tyg-fan tyg-why__cards" data-fan data-fan-rot="8" data-fan-y="28">
        @foreach($page['why']['cards'] as [$tone, $word, $accent, $text])
            <div class="tyg-fan__card tyg-why__card tyg-why__card--{{ $tone }}" data-fan-card>
                <h4>{{ $word }} <span>{{ $accent }}</span></h4>
                <p>{{ $text }}</p>
            </div>
        @endforeach
    </div>
</section>

@include('frontend.tyg.partials.packages', ['services' => $services, 'heading' => $page['packages']])

@include('frontend.tyg.partials.process', [
    'heading' => $page['process']['heading'],
    'intro' => $page['process']['intro'],
    'steps' => $page['process']['steps'],
    'imageAlt' => $page['process']['image_alt'],
    'key' => $page['key'],
])

@include('frontend.tyg.partials.sections', ['section' => 'results', 'logoSet' => $page['key']])

{{-- ============ CTA ============ --}}
<section class="tyg-cta tyg-dark">
    <div class="tyg-container tyg-center">
        <h2 class="tyg-display tyg-display--md" data-split>{{ $page['cta']['heading'] }}<br><span class="tyg-red">Let’s grow together</span></h2>
        <p class="tyg-cta__text" data-reveal>{!! $page['cta']['text'] !!}</p>
        <div class="tyg-cta__btns" data-reveal>
            <a href="#packages" class="tyg-btn tyg-btn--red tyg-btn--lg" data-magnetic>{{ $page['cta']['button'] }}</a>
            <a href="{{ url('/contact') }}" class="tyg-btn tyg-btn--ghost tyg-btn--lg" data-magnetic>Talk to Our Experts</a>
        </div>
        <p class="tyg-cta__small" data-reveal><span>No Long-Term Contracts Required</span> <i>•</i> <span>24h Kickoff Guarantee</span> <i>•</i> <span>Custom Enterprise Scopes</span></p>
    </div>
</section>

@include('frontend.tyg.partials.sections', ['section' => 'explore', 'except' => $page['key']])
@include('frontend.tyg.partials.sections', ['section' => 'faq'])
@endsection
