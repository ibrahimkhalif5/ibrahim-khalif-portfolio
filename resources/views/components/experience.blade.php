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
                <ul class="bullets">
                    @foreach($item['bullets'] as $bullet)
                        <li>{{ $bullet }}</li>
                    @endforeach
                </ul>
                <x-tags :items="$item['technologies']" />
            </div>
        </article>
    @endforeach
</x-section-heading>
