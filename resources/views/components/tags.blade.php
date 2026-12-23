@props(['items'])

<ul class="tags">
    @foreach($items as $item)
        <li>{{ $item }}</li>
    @endforeach
</ul>
