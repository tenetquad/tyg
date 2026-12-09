@extends('frontend.tyg.layout')
@section('title', __('SEO Services'))
@section('meta_description', 'Strategic SEO solutions to rank higher, attract quality traffic and grow your business. Productized SEO services with fixed scope and pricing.')
@section('body_class', 'page-seo')

@section('content')
@php($img = fn ($f) => asset('frontend/tyg/'.$f))

@include('frontend.tyg.partials.hero', ['lines' => ['Boost your', 'website’s'], 'words' => ['Visibility']])

{{-- ============ WHY SEO MATTERS ============ --}}
<section class="tyg-why">
    <img src="{{ $img('torn.png') }}" alt="" class="tyg-torn tyg-torn--l tyg-torn--l-wide" aria-hidden="true"><img src="{{ $img('torn.png') }}" alt="" class="tyg-torn tyg-torn--r" aria-hidden="true">
    <div class="tyg-container tyg-center">
        <h2 class="tyg-display tyg-display--md" data-split>Why SEO <em>matters ?</em></h2>
        <p class="tyg-lead tyg-lead--wide" data-reveal>SEO helps your business get discovered by the right audience at the exact micro-moment of need. It brings consistent, high-quality traffic, builds institutional credibility, and drives long-term revenue growth — completely insulated from per-click media inflation.</p>
    </div>
    <div class="tyg-fan tyg-why__cards" data-fan data-fan-rot="8" data-fan-y="28">
        <div class="tyg-fan__card tyg-why__card tyg-why__card--green" data-fan-card>
            <h4>Get Qualified <span>Leads</span></h4>
            <p>Attract sophisticated decision-makers actively researching solutions, drastically shortening pipeline cycles.</p>
        </div>
        <div class="tyg-fan__card tyg-why__card tyg-why__card--cream" data-fan-card>
            <h4>Increase Organic <span>Visibility</span></h4>
            <p>Dominate high-intent search queries where buyer decisions happen and secure permanent digital real estate.</p>
        </div>
        <div class="tyg-fan__card tyg-why__card tyg-why__card--pink" data-fan-card>
            <h4>Grow <span>Revenue</span></h4>
            <p>Build an owned, compounding discovery pipeline that retains multi-year momentum and drives bottom-line profitability.</p>
        </div>
    </div>
</section>

@include('frontend.tyg.partials.packages', ['services' => $seoServices, 'heading' => 'Everything your website<br>needs to <em>get found</em>'])

@include('frontend.tyg.partials.process', [
    'heading' => 'Our SEO<br><em>process</em>',
    'intro' => 'A clear and proven approach to deliver measurable results.',
    'imageAlt' => 'Strategist planning an SEO roadmap',
    'key' => 'seo',
    'steps' => [
        ['Understand your business', 'Deep dive into your revenue drivers, audience segments, competitive moats, and category nuances.', 'Discovery'],
        ['Build strategy', 'Translate research into a prioritised roadmap of keywords, topics, technical fixes and content that will move the needle.', 'Roadmap'],
        ['Execute & optimise', 'Ship the fixes, briefs and content — then refine pages based on real ranking and engagement data.', 'Delivery'],
        ['Track results', 'Transparent reporting on rankings, traffic and conversions, with clear next steps every cycle.', 'Reporting'],
    ],
])

@include('frontend.tyg.partials.sections', ['section' => 'results', 'logoSet' => 'seo'])

{{-- ============ CTA ============ --}}
<section class="tyg-cta tyg-dark">
    <div class="tyg-container tyg-center">
        <h2 class="tyg-display tyg-display--md" data-split>Ready to get found ?<br><span class="tyg-red">Let’s grow together</span></h2>
        <p class="tyg-cta__text" data-reveal>Stop letting competitors capture the highest-intent customers in your industry. <br>Partner with TYG to engineer an unassailable organic search footprint.</p>
        <div class="tyg-cta__btns" data-reveal>
            <a href="#packages" class="tyg-btn tyg-btn--red tyg-btn--lg" data-magnetic>Start Your SEO Project</a>
            <a href="{{ url('/contact') }}" class="tyg-btn tyg-btn--ghost tyg-btn--lg" data-magnetic>Talk to Our Experts</a>
        </div>
        <p class="tyg-cta__small" data-reveal><span>No Long-Term Contracts Required</span> <i>•</i> <span>24h Kickoff Guarantee</span> <i>•</i> <span>Custom Enterprise Scopes</span></p>
    </div>
</section>

@include('frontend.tyg.partials.sections', ['section' => 'explore', 'except' => 'seo'])
@include('frontend.tyg.partials.sections', ['section' => 'faq'])
@endsection
