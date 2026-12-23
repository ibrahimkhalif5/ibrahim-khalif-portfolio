@props(['id', 'title', 'lead' => null])

<section id="{{ $id }}" {{ $attributes->merge(['class' => 'section']) }}>
    <div class="wrap">
        <header class="section-head">
            <h2>{{ $title }}</h2>
            @if($lead)
                <p>{{ $lead }}</p>
            @endif
        </header>
        {{ $slot }}
    </div>
</section>
