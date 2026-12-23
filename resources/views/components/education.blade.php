<x-section-heading id="education" title="Education" class="section-white">
    <div class="schools">
        @foreach(config('portfolio.education') as $item)
            <article>
                <h3>{{ $item['program'] }}</h3>
                <p>{{ $item['institution'] }}, {{ $item['location'] }}</p>
                @if($item['status'] || $item['period'])
                    <p class="school-status">{{ collect([$item['status'], $item['period']])->filter()->join(', ') }}</p>
                @endif
                @if($item['description'])
                    <p class="muted">{{ $item['description'] }}</p>
                @endif
            </article>
        @endforeach
    </div>
</x-section-heading>
