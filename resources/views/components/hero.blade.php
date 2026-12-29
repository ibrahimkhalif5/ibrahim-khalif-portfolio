<div class="hero" id="top">
    <div class="wrap hero-grid">
        <div>
            <h1>{{ config('portfolio.personal.name') }}</h1>
            <p class="hero-role">{{ config('portfolio.personal.role_line') }}</p>
            <p class="hero-summary">{{ config('portfolio.personal.summary') }}</p>
            <div class="actions">
                <a href="#projects" class="button button-primary">View projects</a>
                <a href="{{ asset(config('portfolio.personal.resume_url')) }}" target="_blank" rel="noopener" class="button">View {{ config('portfolio.personal.resume_label') }}</a>
            </div>
        </div>

        <dl class="facts">
            @foreach(config('portfolio.personal.facts') as $fact)
                <div>
                    <dt>{{ $fact['label'] }}</dt>
                    <dd>
                        {{ $fact['value'] }}
                        @if($fact['detail'])
                            <span>{{ $fact['detail'] }}</span>
                        @endif
                    </dd>
                </div>
            @endforeach
        </dl>
    </div>
</div>
