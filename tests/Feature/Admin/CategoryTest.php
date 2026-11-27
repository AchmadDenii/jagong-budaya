<?php

namespace Tests\Feature\Admin;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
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

    public function testGuestCannotAccessCategoryManagement(): void
    {
        $this->get(route('admin.categories.index'))
            ->assertRedirect(route('login'));
    }

    public function testUnverifiedUserCannotAccessCategoryManagement(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        $this->actingAs($user)
            ->get(route('admin.categories.index'))
            ->assertRedirect(route('verification.notice'));
    }

    public function testCategoryIndexDisplaysCategories(): void
    {
        $user = $this->verifiedUser();

        Category::create([
            'name' => 'Bangunan Bersejarah',
            'slug' => 'bangunan-bersejarah',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('Bangunan Bersejarah')
            ->assertSee('bangunan-bersejarah');
    }

    public function testCategoryCanBeCreated(): void
    {
        $user = $this->verifiedUser();

        $this->actingAs($user)
            ->post(route('admin.categories.store'), [
                'name' => 'Peristiwa Sejarah',
                'slug' => 'peristiwa-sejarah',
                'description' => 'Dokumentasi peristiwa sejarah.',
                'sort_order' => 2,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'name' => 'Peristiwa Sejarah',
            'slug' => 'peristiwa-sejarah',
            'is_active' => true,
        ]);
    }

    public function testCategoryCreationRequiresValidUniqueNameAndSlug(): void
    {
        $user = $this->verifiedUser();

        Category::create([
            'name' => 'Kategori Lama',
            'slug' => 'kategori-lama',
        ]);

        $this->actingAs($user)
            ->from(route('admin.categories.create'))
            ->post(route('admin.categories.store'), [
                'name' => 'Kategori Lama',
                'slug' => 'slug tidak valid',
                'sort_order' => 0,
                'is_active' => 1,
            ])
            ->assertSessionHasErrors(['name', 'slug']);
    }

    public function testCategoryCanBeUpdated(): void
    {
        $user = $this->verifiedUser();

        $category = Category::create([
            'name' => 'Kategori Lama',
            'slug' => 'kategori-lama',
        ]);

        $this->actingAs($user)
            ->put(route('admin.categories.update', $category), [
                'name' => 'Kategori Baru',
                'slug' => 'kategori-baru',
                'description' => 'Deskripsi baru.',
                'sort_order' => 3,
                'is_active' => 0,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Kategori Baru',
            'slug' => 'kategori-baru',
            'is_active' => false,
        ]);
    }

    public function testCategoryCanBeDeletedWhenItHasNoArticles(): void
    {
        $user = $this->verifiedUser();

        $category = Category::create([
            'name' => 'Kategori Kosong',
            'slug' => 'kategori-kosong',
        ]);

        $this->actingAs($user)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }

    public function testCategoryCannotBeDeletedWhenItHasArticles(): void
    {
        $user = $this->verifiedUser();

        $category = Category::create([
            'name' => 'Bangunan Bersejarah',
            'slug' => 'bangunan-bersejarah',
        ]);

        Article::create([
            'category_id' => $category->id,
            'created_by' => $user->id,
            'title' => 'Sejarah Bangunan',
            'slug' => 'sejarah-bangunan',
            'content' => 'Isi dokumentasi sejarah.',
            'status' => 'draft',
        ]);

        $this->actingAs($user)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
        ]);
    }

    public function testCategoryCannotBeUpdatedWithAnotherCategorySlug(): void
    {
        $user = $this->verifiedUser();

        Category::create([
            'name' => 'Kategori Pertama',
            'slug' => 'kategori-pertama',
        ]);

        $category = Category::create([
            'name' => 'Kategori Kedua',
            'slug' => 'kategori-kedua',
        ]);

        $this->actingAs($user)
            ->put(route('admin.categories.update', $category), [
                'name' => 'Kategori Kedua',
                'slug' => 'kategori-pertama',
                'sort_order' => 0,
                'is_active' => 1,
            ])
            ->assertSessionHasErrors('slug');
    }
}
