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

    public function test_the_category_page_shows_its_own_heading(): void
    {
        $category = Category::create([
            'name' => 'Welt', 'slug' => 'welt', 'is_active' => true,
            'heading' => 'Welt News', 'description' => 'Schlagzeilen rund um den Globus.',
        ]);

        $this->get(route('category.show', $category))
            ->assertSee('>Welt News</h1>', false)
            ->assertSee('Schlagzeilen rund um den Globus.');
    }

    public function test_the_seo_copy_migration_fills_the_categories_and_homepage(): void
    {
        $politik = Category::create(['name' => 'Politik', 'slug' => 'politik', 'is_active' => true]);
        $other   = Category::create(['name' => 'Lokal', 'slug' => 'lokal', 'is_active' => true]);

        (require database_path('migrations/2026_12_08_100001_apply_seo_copy_to_homepage_and_categories.php'))->up();

        $politik->refresh();
        $this->assertSame('Politische Nachrichten', $politik->heading);
        $this->assertSame('Aktuelle Politik aus Deutschland – Politische Nachrichten', $politik->meta_title);
        $this->assertStringStartsWith('Aktuelle Nachrichten zur deutschen Politik', $politik->description);
        $this->assertNull($other->refresh()->meta_title);

        $this->get('/')
            ->assertSee('<h1 class="sr-only">Nachrichten aus Berlin</h1>', false)
            ->assertSee('Hauptstadt-Report ist Ihr Nachrichtenportal');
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
