<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryMetaTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_category_page_uses_its_own_meta_title_and_description(): void
    {
        $category = Category::create([
            'name' => 'Politik', 'slug' => 'politik', 'is_active' => true,
            'description'      => 'Sichtbarer Text auf der Seite.',
            'meta_title'       => 'Politik in Berlin & Brandenburg',
            'meta_description' => 'Nachrichten zur Landespolitik.',
        ]);

        $this->get(route('category.show', $category))
            ->assertOk()
            ->assertSee('<title>Politik in Berlin &amp; Brandenburg</title>', false)
            ->assertSee('<meta name="description" content="Nachrichten zur Landespolitik.">', false)
            ->assertSee('<meta property="og:title" content="Politik in Berlin &amp; Brandenburg">', false);
    }

    public function test_without_meta_fields_the_old_defaults_are_used(): void
    {
        $category = Category::create([
            'name' => 'Sport', 'slug' => 'sport', 'is_active' => true,
            'description' => 'Alles zum Sport.',
        ]);

        $this->get(route('category.show', $category))
            ->assertOk()
            ->assertSee('<title>Sport — ', false)
            ->assertSee('<meta name="description" content="Alles zum Sport.">', false);
    }
}
