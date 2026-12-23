<x-section-heading id="about" title="About">
    <div class="about">
        <div class="prose">
            <p>{{ config('portfolio.personal.about_intro') }}</p>
            <p>{{ config('portfolio.personal.about_detail') }}</p>
            <p>{{ config('portfolio.personal.about_paragraph3') }}</p>
            <p>{{ config('portfolio.personal.about_paragraph4') }}</p>
        </div>
        <aside>
            <h3>Open to</h3>
            <ul class="plain-list">
                @foreach(config('portfolio.personal.open_to') as $role)
                    <li>{{ $role }}</li>
                @endforeach
            </ul>
        </aside>
    </div>
</x-section-heading>
