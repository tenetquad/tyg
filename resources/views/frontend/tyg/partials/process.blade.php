{{-- Process tabs + photo panel (Figma "Powering your growth" frames: one photo per step).
     Expects: $heading (HTML), $intro, $steps ([title, description, label][]), $imageAlt,
     $key ('seo' | 'branding' | 'development') — step photos are assets/frontend/tyg/process/{key}-{n}.{jpg|png|webp};
     a missing photo falls back to the shared seo-process.png so the page never shows a hole. --}}
@php($key = $key ?? 'seo')
@php($photo = function (int $n) use ($key) {
    foreach (['jpg', 'png', 'webp'] as $ext) {
        $file = "frontend/tyg/process/{$key}-{$n}.{$ext}";
        if (is_file(base_path('assets/'.$file))) {
            return asset($file);
        }
    }

    return asset('frontend/tyg/seo-process.png');
})
<section class="tyg-seoprocess">
    <div class="tyg-container tyg-seoprocess__grid">
        <div>
            <h2 class="tyg-display tyg-display--md" data-split>{!! $heading !!}</h2>
            <p class="tyg-seoprocess__intro" data-reveal>{{ $intro }}</p>
            <div class="tyg-tabs" data-tabs>
                @foreach($steps as $i => [$t, $d])
                    <button type="button" class="tyg-tab {{ $i === 0 ? 'is-active' : '' }}" data-tab="{{ $i }}">
                        <strong>{{ $t }}</strong>
                        <span>{{ $d }}</span>
                    </button>
                @endforeach
            </div>
        </div>
        <div class="tyg-seoprocess__panel" data-tab-panel>
            @foreach($steps as $i => [$t, $d, $label])
                <figure class="tyg-panel {{ $i === 0 ? 'is-active' : '' }}" data-panel="{{ $i }}">
                    <img src="{{ $photo($i + 1) }}" alt="{{ $imageAlt }} — {{ $t }}" class="tyg-panel__img" loading="{{ $i === 0 ? 'eager' : 'lazy' }}">
                    <figcaption class="tyg-panel__caption">0{{ $i + 1 }} {{ $label }}: {{ $t }}</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
