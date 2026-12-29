@props(['project', 'details', 'images' => []])

@php $label = $project['title']; @endphp

<details class="more">
    <summary><span class="more-open">Read more<span class="sr-only"> about {{ $label }}</span></span><span class="more-close">Show less</span></summary>

    <div class="more-body">
        <section>
            <h4>Overview</h4>
            <div class="prose">
                @foreach($details['overview'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </section>

        <section class="more-pair">
            <div>
                <h4>The problem</h4>
                <p>{{ $details['problem'] }}</p>
            </div>
            <div>
                <h4>The solution</h4>
                <p>{{ $details['solution'] }}</p>
            </div>
        </section>

        @if(!empty($details['capabilities']))
            <section>
                <h4>{{ $details['capabilities_title'] }}</h4>
                <ul class="bullets more-columns">
                    @foreach($details['capabilities'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if(!empty($details['status']))
            <section class="more-pair">
                @foreach($details['status'] as $heading => $items)
                    <div>
                        <h4>{{ $heading }}</h4>
                        <ul class="bullets">
                            @foreach($items as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </section>
        @endif

        @if($images)
            <section>
                <h4>{{ count($images) > 1 ? 'Screenshots' : 'Screenshot' }}</h4>
                <div class="gallery more-gallery">
                    @foreach($images as $image)
                        <button type="button" class="gallery-main" data-gallery-open data-index="{{ $loop->index }}" aria-label="Enlarge {{ $label }} screenshot {{ $loop->iteration }}">
                            <img src="{{ asset($image) }}" data-full="{{ asset($image) }}" alt="{{ $label }} screenshot {{ $loop->iteration }}" loading="lazy" width="1600" height="900">
                        </button>
                    @endforeach
                </div>
            </section>
        @endif

        <section>
            <h4>Architecture</h4>
            <figure class="diagram">
                @foreach($details['architecture']['layers'] as $layer)
                    <div class="layer">
                        <div class="layer-main">
                            <p class="layer-name">{{ $layer['name'] }}</p>
                            <ul @class(['parts', 'parts-chain' => $layer['chain'] ?? false])>
                                @foreach($layer['parts'] as $part)
                                    <li @class(['planned' => isset($part[2])])>
                                        <strong>{{ $part[0] }}@isset($part[2]) <em>Planned</em>@endisset</strong>
                                        <span>{{ $part[1] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        @if(!empty($layer['beside']))
                            <div class="layer-beside">
                                <p class="layer-name">Used by this layer</p>
                                <ul class="parts">
                                    @foreach($layer['beside'] as $part)
                                        <li @class(['planned' => isset($part[2])])>
                                            <strong>{{ $part[0] }}@isset($part[2]) <em>Planned</em>@endisset</strong>
                                            <span>{{ $part[1] }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                    @if(!empty($layer['to']))
                        <p class="layer-link">{{ $layer['to'] }}</p>
                    @endif
                @endforeach
                <figcaption>{{ $details['architecture']['caption'] }}</figcaption>
            </figure>
            <div class="prose">
                @foreach($details['architecture_notes'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </section>

        <section>
            <h4>{{ $details['workflow']['title'] }}</h4>
            @php $number = 1; @endphp
            <div @class(['lanes', 'lanes-split' => count($details['workflow']['lanes']) > 1])>
                @foreach($details['workflow']['lanes'] as $lane)
                    <div>
                        @if($lane['name'])
                            <h5>{{ $lane['name'] }}</h5>
                        @endif
                        <ol class="steps" start="{{ $number }}">
                            @foreach($lane['steps'] as $step)
                                <li @class(['planned' => isset($step[2])]) data-step="{{ $number++ }}">
                                    <strong>{{ $step[0] }}@isset($step[2]) <em>Planned</em>@endisset</strong>
                                    <span>{{ $step[1] }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endforeach
            </div>
        </section>

        <section>
            <h4>Technical challenges and solutions</h4>
            <dl class="challenges">
                @foreach($details['challenges'] as [$title, $text])
                    <div>
                        <dt>{{ $title }}</dt>
                        <dd>{{ $text }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <section>
            <h4>Technology stack</h4>
            <dl class="stack">
                @foreach($details['stack'] as $group => $items)
                    <div>
                        <dt>{{ $group }}</dt>
                        <dd><x-tags :items="$items" /></dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <section>
            <h4>My contribution</h4>
            <p class="prose">{{ $details['contribution'] }}</p>
        </section>

        <button type="button" class="more-collapse" data-collapse>Show less</button>
    </div>
</details>
