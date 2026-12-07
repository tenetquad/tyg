{{-- Centred banner shared by Home (Figma 808-450), SEO (687-1957), Branding (845-528) and Development (913-541).
     Same artwork everywhere, only the words change.
     Expects: $lines (string[]), $words (string[] — one is static, several rotate),
     and optionally $cta / $ctaUrl (button label + target) and $trust / $marquee (false hides them).
     Positions are Figma pixels on the 1440 × 800 frame (see .tyg-hv in tyg.css). --}}
<section class="tyg-hero">
    <div class="tyg-hero__visual" aria-hidden="true">
        <div class="tyg-hero__pill tyg-hv" style="--x:123;--y:199;--w:1195;--h:405" data-hero-blob></div>

        {{-- One tilted ellipse whose stroke fades out towards the middle, so it reads as two arcs --}}
        <svg class="tyg-hero__orbit tyg-hv" style="--x:50;--y:235;--w:1340;--h:348" viewBox="0 0 1340 348" preserveAspectRatio="none" data-hero-orbit>
            <defs>
                <linearGradient id="tyg-orbit" gradientUnits="userSpaceOnUse" x1="-3" y1="174" x2="1343" y2="174">
                    <stop offset="0" stop-color="#b8352b" stop-opacity=".56"/>
                    <stop offset=".36" stop-color="#b8352b" stop-opacity="0"/>
                    <stop offset=".64" stop-color="#b8352b" stop-opacity="0"/>
                    <stop offset="1" stop-color="#b8352b" stop-opacity=".56"/>
                </linearGradient>
            </defs>
            <ellipse cx="670" cy="174" rx="673" ry="113" transform="rotate(-10.4 670 174)" stroke="url(#tyg-orbit)"/>
        </svg>

        {{-- Three hollow petals --}}
        <svg class="tyg-hero__sparks tyg-hv" style="--x:1163.4;--y:153.9;--w:99.1;--h:127.8" viewBox="250 110 310 400" data-hero-sparks>
            <path d="M266 302C270 240 276 190 286 162C296 134 308 124 319 125C331 126 335 142 331 165C325 205 300 245 266 302Z"/>
            <path d="M359 339C388 305 425 262 452 240C466 229 478 230 477 240C475 262 452 285 425 303C402 318 380 329 359 339Z"/>
            <path d="M337 449C375 441 420 436 455 440C495 446 530 464 540 479C543 488 528 493 510 493C455 492 395 470 337 449Z"/>
        </svg>
    </div>

    <div class="tyg-hero__copy">
        <h1 class="tyg-hero__title">
            @foreach($lines as $line)
                <span class="tyg-line"><span>{{ $line }}</span></span>
            @endforeach
            <span class="tyg-line tyg-hero__rotator" @if(count($words) > 1) data-rotator @endif>
                @foreach($words as $word)<em class="{{ $loop->first ? 'is-on' : '' }}">{{ $word }}</em>@endforeach
            </span>
        </h1>
        <a href="{{ $ctaUrl ?? url('/contact') }}" class="tyg-btn tyg-btn--red tyg-hero__cta" data-hero-fade data-magnetic>{{ $cta ?? 'Let’s Grow Together' }}</a>
    </div>

    @if($trust ?? true)
    <div class="tyg-trust" data-hero-fade>
        <div class="tyg-trust__faces">
            @foreach(['t01', 't02', 't03', 't04', 't05'] as $face)
                <img src="{{ asset('frontend/tyg/avatars/'.$face.'.png') }}" alt="">
            @endforeach
        </div>
        <p>Trusted by 500+ home<br>service owners</p>
    </div>
    @endif

    @if($marquee ?? true)
        @include('frontend.tyg.partials.sections', ['section' => 'marquee'])
    @endif
</section>
