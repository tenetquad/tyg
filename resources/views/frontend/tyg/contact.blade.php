@extends('frontend.tyg.layout')
@section('title', __('Contact Us'))
@section('meta_description', 'Let’s build something great together. Tell us about your project — a new website, a branding refresh or a full-scale marketing strategy. Email, call or visit the There You Grow team.')
@section('body_class', 'page-contact')

@section('content')
@php($email = setting('support_email') ?: 'hello@thereyougrow.in')
@php($phone = setting('support_phone') ?: '+91 9574841685')
@php($flash = session('notifyevs'))
@php($serviceOptions = ['SEO Services', 'Branding', 'Development', 'Not sure yet'])

{{-- ============ HERO (Figma 1106-1169: banner copy, no trust row or logo strip) ============ --}}
@include('frontend.tyg.partials.hero', [
    'lines' => ['LET’S BUILD SOMETHING', 'GREAT'],
    'words' => ['Together.'],
    'cta' => 'Get in Touch',
    'ctaUrl' => '#contact-form',
    'trust' => false,
    'marquee' => false,
])

{{-- ============ THREE WAYS TO REACH US ============ --}}
<section class="tyg-hello">
    <div class="tyg-container tyg-hello__grid" data-hello-cards>
        <div class="tyg-hello__card tyg-hello__card--green">
            <span class="tyg-hello__icon" aria-hidden="true">
                <svg viewBox="0 0 60 46"><rect x="3" y="4" width="54" height="38" rx="3"/><path d="M3.5 6.5l25 21a3 3 0 0 0 3.8 0l24.8-21M4 41l19.5-16M56 41L36.5 25"/></svg>
            </span>
            <small>Email Us</small>
            <strong><a href="mailto:{{ $email }}">{{ $email }}</a></strong>
        </div>

        <div class="tyg-hello__card">
            <span class="tyg-hello__icon" aria-hidden="true">
                <svg viewBox="0 0 60 46"><path d="M22.5 8.5h7.5l3 8-4.5 3.5a28 28 0 0 0 12.5 12.5l3.5-4.5 8 3v7.5a3 3 0 0 1-3.3 3A34 34 0 0 1 11.5 11.8a3 3 0 0 1 3-3.3z"/><path d="M38.5 6.5a14 14 0 0 1 12 12M38 13a8 8 0 0 1 5.5 5.5"/></svg>
            </span>
            <small>Call Us</small>
            <strong><a href="tel:{{ preg_replace('/[^+\d]/', '', $phone) }}">{{ $phone }}</a></strong>
        </div>

        <div class="tyg-hello__card tyg-hello__card--pink">
            <span class="tyg-hello__icon" aria-hidden="true">
                <svg viewBox="0 0 60 46"><path d="M30 4c8.8 0 16 6.9 16 15.4C46 30 30 42 30 42S14 30 14 19.4C14 10.9 21.2 4 30 4z"/><ellipse cx="30" cy="19" rx="5.6" ry="6.4"/></svg>
            </span>
            <small>Visit Us</small>
            <strong>Mumbai, India</strong>
        </div>
    </div>
</section>

{{-- ============ TELL US ABOUT YOUR PROJECT ============ --}}
<section class="tyg-touch tyg-dark" id="contact-form">
    <div class="tyg-container tyg-touch__grid">
        <div class="tyg-touch__copy">
            <h2 class="tyg-display" data-split>TELL US<br>ABOUT<br>YOUR <em>PROJECT</em></h2>
            <p data-reveal>Whether you need a new website, a branding refresh, or a full-scale marketing strategy — we’re here to help.</p>
            <ul class="tyg-touch__list" data-reveal>
                <li>Free Consultation</li>
                <li>Tailored Solutions</li>
                <li>Dedicated Support</li>
            </ul>
        </div>

        <form class="tyg-form" method="POST" action="{{ route('contact.us') }}" data-contact-form>
            @csrf

            @if($flash)
                <p class="tyg-form__flash {{ ($flash['type'] ?? '') === 'success' ? 'is-ok' : 'is-err' }}" role="status">{{ $flash['message'] ?? '' }}</p>
            @endif

            @if($errors->any())
                <ul class="tyg-form__errors" role="alert">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="tyg-form__grid">
                <div class="tyg-field">
                    <label for="contact-name">Your Name</label>
                    <input id="contact-name" type="text" name="name" value="{{ old('name') }}" placeholder="Alice" autocomplete="name" required>
                </div>

                <div class="tyg-field">
                    <label for="contact-email">Your Email</label>
                    <input id="contact-email" type="email" name="email" value="{{ old('email') }}" placeholder="abc@gmail.com" autocomplete="email" required>
                </div>

                <div class="tyg-field">
                    <label for="contact-phone">Phone Number</label>
                    <input id="contact-phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="+91 1201201200" autocomplete="tel">
                </div>

                <div class="tyg-field">
                    <label for="contact-service">Select Service</label>
                    <select id="contact-service" name="service">
                        <option value="">Choose a service</option>
                        @foreach($serviceOptions as $option)
                            <option value="{{ $option }}" @selected(old('service') === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tyg-field tyg-field--wide">
                    <label for="contact-message">Your Message</label>
                    <textarea id="contact-message" name="massage" rows="5" placeholder="Tell us about your goals, timeline, and what you’re looking to build.." required>{{ old('massage') }}</textarea>
                </div>
            </div>

            <button type="submit" class="tyg-btn tyg-btn--red tyg-form__submit" data-magnetic>
                Send Message <span aria-hidden="true">→</span>
            </button>
        </form>
    </div>
</section>

{{-- ============ FAQ (shared section, same questions as the Figma frame) ============ --}}
@include('frontend.tyg.partials.sections', ['section' => 'faq'])

{{-- ============ CTA ============ --}}
<section class="tyg-cta contact-cta tyg-dark tyg-center">
    <div class="tyg-container">
        <h2 class="tyg-display" data-split>LET’S TALK ABOUT<br>YOUR <em>Growth.</em></h2>
        <p class="tyg-cta__text" data-reveal>Tell us about your business and where you want it to go.</p>
        <div class="tyg-cta__btns" data-reveal>
            <a href="#contact-form" class="tyg-btn tyg-btn--red tyg-btn--lg" data-magnetic>Let’s Grow Together →</a>
            <a href="{{ route('tyg.seo-services') }}" class="tyg-btn tyg-btn--light tyg-btn--lg" data-magnetic>Explore Our Services →</a>
        </div>
    </div>
</section>
@endsection
