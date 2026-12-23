<x-section-heading id="skills" title="Skills">
    <dl class="skills">
        @foreach(config('portfolio.skills.categories') as $category)
            <div>
                <dt>{{ $category['name'] }}</dt>
                <dd>{{ collect($category['skills'])->pluck('name')->join(', ') }}</dd>
            </div>
        @endforeach
    </dl>
</x-section-heading>
