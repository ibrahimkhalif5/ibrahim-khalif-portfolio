<?php

namespace Tests\Feature;

use Illuminate\Support\Str;
use Tests\TestCase;

class ProjectDetailsTest extends TestCase
{
    public function test_every_featured_project_has_details_behind_read_more(): void
    {
        $featured = collect(config('portfolio.projects.items'))->where('featured', true);
        $slugs = $featured->map(fn ($project) => Str::slug($project['title']))->values()->all();

        $this->assertSame([], array_diff($slugs, array_keys(config('project_details'))));

        $response = $this->get('/')->assertOk();

        foreach ($slugs as $slug) {
            $response->assertSee(config("project_details.{$slug}.problem"));
        }
    }

    public function test_every_project_is_still_listed(): void
    {
        $response = $this->get('/')->assertOk();

        foreach (config('portfolio.projects.items') as $project) {
            $response->assertSee($project['title']);
        }
    }
}
