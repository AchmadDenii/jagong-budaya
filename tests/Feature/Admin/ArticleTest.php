<?php

namespace Tests\Feature\Admin;

use App\Models\Article;
use App\Models\Category;
use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArticleTest extends TestCase
{
    use RefreshDatabase;

    private function verifiedUser(): User
    {
        /** @var User $user */
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        return $user;
    }

    private function activeCategory(): Category
    {
        return Category::create([
            'name' => 'Sejarah Surabaya',
            'slug' => 'sejarah-surabaya',
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }

    private function articleData(Category $category): array
    {
        return [
            'category_id' => $category->id,
            'title' => 'Sejarah Pertempuran Surabaya',
            'slug' => 'sejarah-pertempuran-surabaya',
            'excerpt' => 'Dokumentasi sejarah pertempuran Surabaya.',
            'content' => 'Isi artikel mengenai sejarah pertempuran Surabaya.',
            'historical_date_label' => '10 November 1945',
            'location' => 'Surabaya',
            'status' => 'draft',
        ];
    }

    public function testGuestCannotAccessArticleManagement(): void
    {
        $this->get(route('admin.articles.index'))
            ->assertRedirect(route('login'));
    }

    public function testUnverifiedUserCannotAccessArticleManagement(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        $this->actingAs($user)
            ->get(route('admin.articles.index'))
            ->assertRedirect(route('verification.notice'));
    }

    public function testArticleIndexDisplaysArticles(): void
    {
        $user = $this->verifiedUser();
        $category = $this->activeCategory();

        $article = Article::create([
            ...$this->articleData($category),
            'created_by' => $user->id,
        ]);

        $this->actingAs($user)
            ->get(route('admin.articles.index'))
            ->assertOk()
            ->assertSee($article->title)
            ->assertSee($article->slug);
    }

    public function testArticleCanBeCreated(): void
    {
        Storage::fake('public');

        $user = $this->verifiedUser();
        $category = $this->activeCategory();

        $data = $this->articleData($category);
        $data['status'] = 'published';
        $data['cover'] = UploadedFile::fake()->image('cover.jpg');

        $this->actingAs($user)
            ->post(route('admin.articles.store'), $data)
            ->assertRedirect(route('admin.articles.index'))
            ->assertSessionHas('status');

        $article = Article::where('slug', 'sejarah-pertempuran-surabaya')->first();

        $this->assertNotNull($article);
        $this->assertSame($user->id, $article->created_by);
        $this->assertSame('published', $article->status);
        $this->assertNotNull($article->published_at);
        $this->assertNotNull($article->cover_media_id);

        $media = Media::find($article->cover_media_id);

        $this->assertNotNull($media);
        $this->assertSame('cover.jpg', $media->original_name);
        $this->assertTrue(Storage::disk('public')->exists($media->path));
    }

    public function testArticleCannotBeCreatedWithInactiveCategory(): void
    {
        $user = $this->verifiedUser();

        $category = Category::create([
            'name' => 'Kategori Nonaktif',
            'slug' => 'kategori-nonaktif',
            'sort_order' => 1,
            'is_active' => false,
        ]);

        $this->actingAs($user)
            ->from(route('admin.articles.create'))
            ->post(route('admin.articles.store'), $this->articleData($category))
            ->assertSessionHasErrors('category_id');

        $this->assertDatabaseCount('articles', 0);
    }

    public function testArticleCreationRequiresValidTitleAndContent(): void
    {
        $user = $this->verifiedUser();
        $category = $this->activeCategory();

        $data = $this->articleData($category);
        $data['title'] = '';
        $data['content'] = '';

        $this->actingAs($user)
            ->from(route('admin.articles.create'))
            ->post(route('admin.articles.store'), $data)
            ->assertSessionHasErrors(['title', 'content']);

        $this->assertDatabaseCount('articles', 0);
    }

    public function testDuplicateArticleSlugIsResolvedAutomaticallyWhenSlugIsEmpty(): void
    {
        $user = $this->verifiedUser();
        $category = $this->activeCategory();

        Article::create([
            ...$this->articleData($category),
            'created_by' => $user->id,
        ]);

        $data = $this->articleData($category);
        $data['slug'] = null;

        $this->actingAs($user)
            ->post(route('admin.articles.store'), $data)
            ->assertRedirect(route('admin.articles.index'));

        $this->assertDatabaseHas('articles', [
            'slug' => 'sejarah-pertempuran-surabaya-2',
        ]);
    }

    public function testArticleCanBeUpdated(): void
    {
        $user = $this->verifiedUser();
        $category = $this->activeCategory();

        $article = Article::create([
            ...$this->articleData($category),
            'created_by' => $user->id,
        ]);

        $data = $this->articleData($category);
        $data['title'] = 'Sejarah Baru Surabaya';
        $data['slug'] = 'sejarah-baru-surabaya';
        $data['status'] = 'published';

        $this->actingAs($user)
            ->put(route('admin.articles.update', $article), $data)
            ->assertRedirect(route('admin.articles.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'title' => 'Sejarah Baru Surabaya',
            'slug' => 'sejarah-baru-surabaya',
            'status' => 'published',
        ]);

        $this->assertNotNull($article->fresh()->published_at);
    }

    public function testArticleCanKeepItsInactiveCategoryWhenUpdated(): void
    {
        $user = $this->verifiedUser();

        $category = Category::create([
            'name' => 'Kategori Lama',
            'slug' => 'kategori-lama',
            'sort_order' => 1,
            'is_active' => false,
        ]);

        $article = Article::create([
            ...$this->articleData($category),
            'created_by' => $user->id,
        ]);

        $data = $this->articleData($category);
        $data['title'] = 'Artikel Diperbarui';

        $this->actingAs($user)
            ->put(route('admin.articles.update', $article), $data)
            ->assertRedirect(route('admin.articles.index'));

        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'category_id' => $category->id,
            'title' => 'Artikel Diperbarui',
        ]);
    }

    public function testArticleCoverCanBeReplaced(): void
    {
        Storage::fake('public');

        $user = $this->verifiedUser();
        $category = $this->activeCategory();

        $oldPath = UploadedFile::fake()
            ->image('old-cover.jpg')
            ->store('articles/covers', 'public');

        $oldMedia = Media::create([
            'uploaded_by' => $user->id,
            'disk' => 'public',
            'path' => $oldPath,
            'original_name' => 'old-cover.jpg',
            'mime_type' => 'image/jpeg',
            'size_bytes' => 1000,
        ]);

        $article = Article::create([
            ...$this->articleData($category),
            'created_by' => $user->id,
            'cover_media_id' => $oldMedia->id,
        ]);

        $data = $this->articleData($category);
        $data['cover'] = UploadedFile::fake()->image('new-cover.jpg');

        $this->actingAs($user)
            ->put(route('admin.articles.update', $article), $data)
            ->assertRedirect(route('admin.articles.index'));

        $article->refresh();

        $this->assertNotSame($oldMedia->id, $article->cover_media_id);

        $this->assertDatabaseMissing('media', [
            'id' => $oldMedia->id,
        ]);

        $this->assertFalse(Storage::disk('public')->exists($oldPath));

        $this->assertDatabaseHas('media', [
            'id' => $article->cover_media_id,
            'original_name' => 'new-cover.jpg',
        ]);

        $newMedia = Media::findOrFail($article->cover_media_id);

        $this->assertTrue(Storage::disk('public')->exists($newMedia->path));
    }

    public function testArticleCanBeDeletedWithItsUnusedCoverMedia(): void
    {
        Storage::fake('public');

        $user = $this->verifiedUser();
        $category = $this->activeCategory();

        $coverPath = UploadedFile::fake()
            ->image('cover.jpg')
            ->store('articles/covers', 'public');

        $media = Media::create([
            'uploaded_by' => $user->id,
            'disk' => 'public',
            'path' => $coverPath,
            'original_name' => 'cover.jpg',
            'mime_type' => 'image/jpeg',
            'size_bytes' => 1000,
        ]);

        $article = Article::create([
            ...$this->articleData($category),
            'created_by' => $user->id,
            'cover_media_id' => $media->id,
        ]);

        $this->actingAs($user)
            ->delete(route('admin.articles.destroy', $article))
            ->assertRedirect(route('admin.articles.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('articles', [
            'id' => $article->id,
        ]);

        $this->assertDatabaseMissing('media', [
            'id' => $media->id,
        ]);

        $this->assertFalse(Storage::disk('public')->exists($coverPath));
    }
}
