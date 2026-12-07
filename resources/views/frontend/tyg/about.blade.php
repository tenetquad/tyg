@extends('frontend.tyg.layout')
@section('title', __('About Us'))
@section('meta_description', 'Meet There You Grow, a strategy-led SEO, branding and development team building memorable brands and measurable growth.')
@section('body_class', 'page-about')

@section('content')
@php($img = fn ($f) => asset('frontend/tyg/'.$f))

{{-- ============ HERO (same partial + frame as the home page) ============ --}}
@include('frontend.tyg.partials.hero', [
    'lines' => ['STRATEGY MEETS', 'CREATIVITY'],
    'words' => ['That’s TYG'],
])

{{-- ============ A COMMON OBSERVATION ============ --}}
<section class="about-observation">
    <div class="tyg-container about-observation__grid">
        <div class="about-observation__visual" data-reveal>
            <img src="{{ $img('about-observation.png') }}" alt="Brand strategy notes on a desk" loading="lazy">
            <div class="about-observation__tag" data-about-tag>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9.6 17.5h4.8M10.6 20.6h2.8M12 2.6a6.4 6.4 0 0 0-3.7 11.6c.5.4.8 1 .8 1.6v.2h5.8v-.2c0-.6.3-1.2.8-1.6A6.4 6.4 0 0 0 12 2.6z"/><path d="M12 9.4v3.4"/></svg>
                <span>IDEAS</span><span>STRATEGY</span><span>RESULTS</span>
            </div>
        </div>

        <div class="about-observation__copy">
            <h2 class="tyg-display" data-split>A COMMON<br>OBSERVATION A<br>BIGGER <em>VISION.</em></h2>

            <p class="about-observation__story" data-reveal>“Founders would walk us through their marketing. The website had been redesigned last year. Content went out on schedule. The ad account was spending every day. Another launch was coming up.”</p>

            <div class="about-observation__question" data-reveal>
                <p>“Why isn’t any of this adding up?”</p>
            </div>

            <p class="about-observation__story" data-reveal>“Saurav would open the data and find the answer was rarely where everyone was looking. Kajol would look at the brand and find the ads, the website and the message each pulling a different way.”</p>

            <p class="about-observation__answer" data-reveal>“The work wasn’t the problem. The way it was split up was.”</p>
        </div>
    </div>
</section>

{{-- ============ SAURAV ============ --}}
<section class="about-saurav tyg-dark">
    <div class="tyg-container about-profile">
        <div class="about-profile__photo" data-about-portrait>
            <img src="{{ $img('about-saurav.png') }}" alt="Saurav Agarwal" loading="lazy">
        </div>
        <div class="about-profile__copy">
            <p class="about-profile__eyebrow" data-reveal>CO-FOUNDER</p>
            <h2 class="tyg-display about-profile__name" data-split>SAURAV <em>AGARWAL.</em></h2>
            <h3 data-reveal>SAURAV DOESN’T LOOK AT MARKETING IN ISOLATION.</h3>
            <p data-reveal>Saurav Agarwal is the Co-founder of There You Grow, working at the intersection of SEO, technology, and AI. He combines data-driven search strategies, technical expertise, and automation to help businesses achieve sustainable organic growth. Driven by curiosity and an analytical mindset, he constantly explores smarter ways to solve complex challenges, build efficient systems, and scale businesses.</p>
        </div>
    </div>
</section>

{{-- ============ KAJOL ============ --}}
<section class="about-kajol">
    <div class="tyg-container about-profile about-profile--flip">
        <div class="about-profile__copy">
            <p class="about-profile__eyebrow" data-reveal>CO-FOUNDER</p>
            <h2 class="tyg-display about-profile__name" data-split>KAJOL <em>MOTIRAMANI.</em></h2>
            <h3 data-reveal>KAJOL NOTICES WHEN SOMETHING FEELS OFF, USUALLY BEFORE ANYONE CAN SAY WHY.</h3>
            <p data-reveal>Kajol Motiramani is the Co-founder of There You Grow, with over nine years of experience in brand strategy, marketing, and growth. She helps businesses find their positioning, define their narrative, and bring it to life through go-to-market strategies, product launches, campaigns, and brand experiences. She bridges the gap between strategy and execution, combining creative thinking with commercial understanding to build brands that connect and grow.</p>
        </div>
        <div class="about-profile__photo" data-about-portrait>
            <img src="{{ $img('about-kajol.png') }}" alt="Kajol Matiramani" loading="lazy">
        </div>
    </div>
</section>

{{-- ============ BETTER TOGETHER ============ --}}
<section class="about-together tyg-dark">
    <div class="tyg-container">
        <h2 class="tyg-display tyg-center" data-split>BETTER <em>TOGETHER.</em></h2>
        <p class="about-together__lead" data-reveal>Saurav works on what makes a business perform. Kajol works on what makes people care. On their own, each of them could fix half the problem.</p>

        <div class="about-together__grid">
            <div class="about-together__copy">
                <h3 data-reveal>SO THEY STOPPED WORKING SEPARATELY.</h3>
                <p class="about-together__quote" data-reveal>“There You Grow puts branding, SEO and development in one team, working from the same brief towards the same goal.”</p>

                <div class="about-together__cards" data-reveal>
                    <div class="about-together__card about-together__card--pink">
                        <b>THE FRONT · KAJOL</b>
                        <span>What people see, feel and remember</span>
                    </div>
                    <i class="about-together__plus" aria-hidden="true">+</i>
                    <div class="about-together__card about-together__card--green">
                        <b>THE BACK · SAURAV</b>
                        <span>What makes it work, measure and grow</span>
                    </div>
                </div>
            </div>

            <div class="about-together__photo" data-about-drift>
                <img src="{{ $img('about-together.png') }}" alt="Kajol Matiramani and Saurav Agarwal" loading="lazy">
            </div>
        </div>
    </div>
</section>

{{-- ============ GET KNOWN / FOUND / BUILT (same markup + animation as home) ============ --}}
<section class="tyg-pillars">
    <img src="{{ $img('torn.png') }}" alt="" class="tyg-torn tyg-torn--l" aria-hidden="true"><img src="{{ $img('torn.png') }}" alt="" class="tyg-torn tyg-torn--r" aria-hidden="true">
    <div class="tyg-pillars__row" data-pillars>
        <a href="{{ route('tyg.branding-services') }}" class="tyg-pillar tyg-pillar--green">
            <small>Branding</small><strong>Get<br>Known.</strong>
        </a>
        <a href="{{ route('tyg.seo-services') }}" class="tyg-pillar tyg-pillar--cream">
            <small>SEO</small><strong>Get<br>Found.</strong>
        </a>
        <a href="{{ route('tyg.development-services') }}" class="tyg-pillar tyg-pillar--pink">
            <small>Development</small><strong>Get<br>Built.</strong>
        </a>
    </div>
</section>

{{-- ============ WHAT DRIVE US ============ --}}
<section class="about-drives">
    <div class="tyg-container">
        <h2 class="tyg-display tyg-center" data-split>WHAT DRIVE<br><em>US</em></h2>
    </div>

    {{-- same card fan as the home page: hovering a card makes it the centre, swipes on phones --}}
    <div class="tyg-fan about-drives__fan" data-fan data-fan-rot="2.5" data-fan-y="20">
        <article class="tyg-fan__card about-drive" data-fan-card><h3>STRATEGY</h3><p>Smart strategies for real business growth.</p></article>
        <article class="tyg-fan__card about-drive" data-fan-card><h3>CREATIVITY</h3><p>Fresh ideas that make an impact.</p></article>
        <article class="tyg-fan__card about-drive is-red" data-fan-card><h3>PERFORMANCE</h3><p>Data-backed solutions for better results.</p></article>
        <article class="tyg-fan__card about-drive" data-fan-card><h3>PARTNERSHIP</h3><p>A long-term partner invested in your success.</p></article>
    </div>
</section>

{{-- ============ CTA (same block as the other TYG pages) ============ --}}
<section class="tyg-cta about-cta tyg-dark tyg-center">
    <div class="tyg-container">
        <h2 class="tyg-display" data-split>LET’S TALK ABOUT<br>YOUR <em>Growth.</em></h2>
        <p class="tyg-cta__text" data-reveal>Tell us about your business and where you want it to go.</p>
        <div class="tyg-cta__btns" data-reveal>
            <a href="{{ url('/contact') }}" class="tyg-btn tyg-btn--red tyg-btn--lg" data-magnetic>Let’s Grow Together →</a>
            <a href="{{ route('tyg.seo-services') }}" class="tyg-btn tyg-btn--light tyg-btn--lg" data-magnetic>Explore Our Services →</a>
        </div>
    </div>
</section>
@endsection
