<x-section-heading id="experience" title="Experience" :lead="config('portfolio.experience.lead')" class="section-white">
    @foreach(config('portfolio.experience.items') as $item)
        <article class="job">
            <div class="job-head">
                <h3>{{ $item['role'] }}</h3>
                <p>{{ $item['company'] }}</p>
                @if(!empty($item['department']))
                    <p class="muted">{{ $item['department'] }}</p>
                @endif
                @if(!empty($item['period']))
                    <p class="muted">{{ $item['period'] }}</p>
                @endif
            </div>
            <div>
                <p class="job-summary">{{ $item['summary'] }}</p>
                @foreach($item['groups'] as $heading => $bullets)
                    <h4>{{ $heading }}</h4>
                    <ul class="bullets">
                        @foreach($bullets as $bullet)
                            <li>{{ $bullet }}</li>
                        @endforeach
                    </ul>
                @endforeach
                <x-tags :items="$item['technologies']" />
            </div>
        </article>
    @endforeach
</x-section-heading>
