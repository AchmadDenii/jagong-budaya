<?php

namespace Tests\Feature\Admin;

use App\Models\Archive;
use App\Models\Article;
use App\Models\Category;
use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function testDashboardDisplaysAccurateDatabaseStatistics(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $category = Category::create([
            'name' => 'Bangunan Bersejarah',
            'slug' => 'bangunan-bersejarah',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Category::create([
            'name' => 'Kategori Nonaktif',
            'slug' => 'kategori-nonaktif',
            'sort_order' => 2,
            'is_active' => false,
        ]);

        Article::create([
            'category_id' => $category->id,
            'created_by' => $user->id,
            'title' => 'Sejarah Bangunan Bersejarah',
            'slug' => 'sejarah-bangunan-bersejarah',
            'content' => 'Isi artikel sejarah.',
            'status' => 'published',
            'published_at' => now(),
        ]);

        Article::create([
            'category_id' => $category->id,
            'created_by' => $user->id,
            'title' => 'Dokumentasi Sejarah Lokal',
            'slug' => 'dokumentasi-sejarah-lokal',
            'content' => 'Isi artikel draft.',
            'status' => 'draft',
        ]);

        Archive::create([
            'created_by' => $user->id,
            'title' => 'Foto Dokumentasi Sejarah',
            'slug' => 'foto-dokumentasi-sejarah',
            'archive_type' => 'photo',
            'status' => 'published',
            'published_at' => now(),
        ]);

        Media::create([
            'uploaded_by' => $user->id,
            'disk' => 'public',
            'path' => 'test/foto-sejarah.jpg',
            'original_name' => 'foto-sejarah.jpg',
            'mime_type' => 'image/jpeg',
            'size_bytes' => 1024,
        ]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('stats', function (array $stats): bool {
                return $stats['articles'] === 2
                    && $stats['published_articles'] === 1
                    && $stats['draft_articles'] === 1
                    && $stats['archives'] === 1
                    && $stats['categories'] === 1
                    && $stats['media'] === 1;
            })
            ->assertSee('Sejarah Bangunan Bersejarah')
            ->assertSee('Dokumentasi Sejarah Lokal');
    }

    public function testUnverifiedUserCannotAccessDashboard(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('verification.notice'));
    }
}
