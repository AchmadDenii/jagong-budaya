<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleSearchTest extends TestCase
{
    use RefreshDatabase;

    private function createCategory(string $name = 'Kategori Umum'): Category
    {
        $slug = str($name)->slug()->toString();

        return Category::firstOrCreate(
            ['slug' => $slug],
            [
                'name' => $name,
                'sort_order' => 1,
                'is_active' => true,
            ]
        );
    }

    private function createArticle(array $overrides = []): Article
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $category = $overrides['category'] ?? $this->createCategory();

        unset($overrides['category']);

        return Article::create(array_merge([
            'category_id' => $category->id,
            'created_by' => $user->id,
            'title' => 'Catatan Sejarah Taman',
            'slug' => 'catatan-sejarah-taman',
            'excerpt' => 'Dokumentasi sejarah lokal.',
            'content' => 'Tulisan mengenai sejarah dan budaya lokal.',
            'historical_date_label' => '10 November 1945',
            'location' => 'Taman, Sidoarjo',
            'status' => 'published',
            'published_at' => now(),
        ], $overrides));
    }

    public function testSearchFindsArticleByTitle(): void
    {
        $article = $this->createArticle([
            'title' => 'Sejarah Jembatan Sepanjang',
            'slug' => 'sejarah-jembatan-sepanjang',
        ]);

        $this->get('/artikel?q=Jembatan')
            ->assertOk()
            ->assertSee($article->title);
    }

    public function testSearchFindsArticleByContent(): void
    {
        $article = $this->createArticle([
            'title' => 'Catatan Peristiwa Lama',
            'slug' => 'catatan-peristiwa-lama',
            'content' => 'Dokumentasi mengenai pertempuran di wilayah Taman.',
        ]);

        $this->get('/artikel?q=pertempuran')
            ->assertOk()
            ->assertSee($article->title);
    }

    public function testSearchFindsArticleByCategoryName(): void
    {
        $category = $this->createCategory('Arsip Perjuangan');

        $article = $this->createArticle([
            'category' => $category,
            'title' => 'Dokumentasi Lama',
            'slug' => 'dokumentasi-lama',
        ]);

        $this->get('/artikel?q=Perjuangan')
            ->assertOk()
            ->assertSee($article->title);
    }

    public function testSearchDoesNotDisplayDraftOrUnpublishedArticles(): void
    {
        $this->createArticle([
            'title' => 'Sejarah Draft',
            'slug' => 'sejarah-draft',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $this->createArticle([
            'title' => 'Sejarah Belum Terbit',
            'slug' => 'sejarah-belum-terbit',
            'status' => 'published',
            'published_at' => null,
        ]);

        $publishedArticle = $this->createArticle([
            'title' => 'Sejarah yang Sudah Terbit',
            'slug' => 'sejarah-sudah-terbit',
        ]);

        $this->get('/artikel?q=Sejarah')
            ->assertOk()
            ->assertSee($publishedArticle->title)
            ->assertDontSee('Sejarah Draft')
            ->assertDontSee('Sejarah Belum Terbit');
    }

    public function testSearchDisplaysEmptyResultWhenNoArticleMatches(): void
    {
        $this->createArticle();

        $this->get('/artikel?q=kata-yang-tidak-ada')
            ->assertOk()
            ->assertDontSee('Catatan Sejarah Taman');
    }

    public function testPaginationPreservesSearchKeyword(): void
    {
        for ($i = 1; $i <= 10; ++$i) {
            $this->createArticle([
                'title' => "Arsip Taman {$i}",
                'slug' => "arsip-taman-{$i}",
            ]);
        }

        $this->get('/artikel?q=Arsip')
            ->assertOk()
            ->assertSee('q=Arsip', false);
    }
}
