@php
    $projects = collect(config('portfolio.projects.items'));

    // Screenshots are matched by file name: {project-slug}.webp, {project-slug}-1.webp, ...
    $files = is_dir(public_path('images/projects')) ? scandir(public_path('images/projects')) : [];
    $screenshots = function (string $title) use ($files) {
        $slug = preg_quote(Illuminate\Support\Str::slug($title), '/');
        $found = [];
        foreach ($files as $file) {
            if (preg_match("/^{$slug}(?:-(\d+))?\.(?:png|jpe?g|webp|gif)$/i", $file, $match)) {
                $found[(int) ($match[1] ?? 0)] = 'images/projects/' . $file;
            }
        }
        ksort($found);

        return array_values($found);
    };
@endphp

<x-section-heading id="projects" title="Projects" :lead="config('portfolio.projects.lead')">
    @foreach($projects->where('featured', true) as $project)
        @php $images = $screenshots($project['title']); @endphp
        <article class="feature">
            <div class="feature-body">
                <p class="category">{{ $project['category'] }}</p>
                <h3>{{ $project['title'] }}</h3>
                <p>{{ $project['description'] }}</p>
                <x-tags :items="$project['technologies']" />
                @if($project['github'])
                    <a class="text-link" href="{{ $project['github'] }}" target="_blank" rel="noopener noreferrer" aria-label="View the {{ $project['title'] }} code on GitHub">View code on GitHub</a>
                @endif
            </div>
            @if(!empty($project['flow']))
                <ol class="flow" aria-label="How {{ $project['title'] }} works">
                    @foreach($project['flow'] as $step)
                        <li>
                            <strong>{{ $step['title'] }}</strong>
                            <span>{{ $step['detail'] }}</span>
                        </li>
                    @endforeach
                </ol>
            @endif
            @if($images)
                <div class="gallery feature-gallery">
                    @foreach($images as $image)
                        <button type="button" class="gallery-main" data-gallery-open data-index="{{ $loop->index }}" aria-label="Enlarge {{ $project['title'] }} screenshot {{ $loop->iteration }}">
                            <img src="{{ asset($image) }}" data-full="{{ asset($image) }}" alt="{{ $project['title'] }} screenshot {{ $loop->iteration }}" loading="lazy" width="1600" height="900">
                        </button>
                    @endforeach
                </div>
            @endif
        </article>
    @endforeach

    <div class="project-grid">
        @foreach($projects->where('featured', false) as $project)
            @php $images = $screenshots($project['title']); @endphp
            <article class="project">
                @if($images)
                    <div class="gallery">
                        <button type="button" class="gallery-main" data-gallery-open data-index="0" aria-label="View {{ $project['title'] }} screenshots">
                            <img src="{{ asset($images[0]) }}" data-full="{{ asset($images[0]) }}" alt="{{ $project['title'] }} screenshot" loading="lazy" width="1600" height="904">
                            @if(count($images) > 1)
                                <span class="gallery-count">{{ count($images) }} screenshots</span>
                            @endif
                        </button>
                        @foreach(array_slice($images, 1) as $image)
                            <span hidden data-full="{{ asset($image) }}"></span>
                        @endforeach
                    </div>
                @endif
                <div class="project-body">
                    <p class="category">{{ $project['category'] }}</p>
                    <h3>{{ $project['title'] }}</h3>
                    <p>{{ $project['description'] }}</p>
                    <x-tags :items="$project['technologies']" />
                    @if($project['url'])
                        <a class="text-link" href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Visit {{ $project['title'] }}">Visit site</a>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
</x-section-heading>
