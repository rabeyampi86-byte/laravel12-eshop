<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PermissionSeeder::class);
    }

    private function userWithRole(string $role): User
    {
        return User::factory()->create()->assignRole($role);
    }

    public function test_admin_and_staff_can_add_edit_and_delete_posts(): void
    {
        foreach (['admin', 'staff'] as $role) {
            $user = $this->userWithRole($role);
            $this->actingAs($user);

            $this->get('/admin/posts')->assertOk()->assertSee('Add post');

            $this->post('/admin/posts', ['title' => "Hello $role", 'description' => 'First post'])
                ->assertSessionHas('success');
            $post = Post::where('title', "Hello $role")->firstOrFail();
            $this->assertTrue($post->user->is($user));
            $this->get('/admin/posts')->assertSee("Hello $role")->assertSee($user->name);

            $this->put("/admin/posts/{$post->id}", ['title' => 'Changed', 'description' => 'New'])
                ->assertSessionHas('success');
            $this->assertSame('Changed', $post->fresh()->title);

            $this->delete("/admin/posts/{$post->id}")->assertSessionHas('success');
            $this->assertModelMissing($post);
        }
    }

    public function test_title_and_description_are_required(): void
    {
        $this->actingAs($this->userWithRole('staff'));

        $this->from('/admin/posts')
            ->post('/admin/posts', ['form' => 'create', 'title' => '', 'description' => ''])
            ->assertRedirect('/admin/posts')
            ->assertSessionHasErrors(['title', 'description']);
        $this->assertSame(0, Post::count());

        // The page opens the modal again, with the error in it
        $this->followingRedirects()->from('/admin/posts')
            ->post('/admin/posts', ['form' => 'create', 'title' => '', 'description' => 'x'])
            ->assertSee('The title field is required.')
            ->assertSee('getOrCreateInstance(postModal).show()', false);
    }

    public function test_search_finds_posts_by_title(): void
    {
        $user = $this->userWithRole('admin');
        $user->posts()->create(['title' => 'Eid sale', 'description' => 'a']);
        $user->posts()->create(['title' => 'New lamps', 'description' => 'b']);

        $this->actingAs($user)->get('/admin/posts?search=eid')->assertOk()
            ->assertSee('Eid sale')->assertDontSee('New lamps');
    }

    public function test_other_roles_cannot_open_posts(): void
    {
        $writer = $this->userWithRole('admin');
        $post = $writer->posts()->create(['title' => 'T', 'description' => 'D']);

        foreach (['customer', 'delivery'] as $role) {
            $this->actingAs($this->userWithRole($role));
            $this->get('/admin/posts')->assertForbidden();
            $this->post('/admin/posts', ['title' => 'X', 'description' => 'Y'])->assertForbidden();
            $this->delete("/admin/posts/{$post->id}")->assertForbidden();
        }
        $this->assertModelExists($post);
        $this->assertSame(1, Post::count());
    }

    public function test_menu_shows_posts_only_with_the_permission(): void
    {
        $this->actingAs($this->userWithRole('staff'))->get('/admin')->assertSee('/admin/posts');
        $this->actingAs($this->userWithRole('delivery'))->get('/admin')
            ->assertDontSee('/admin/posts');
    }

    public function test_a_post_stays_when_its_writer_is_deleted(): void
    {
        $writer = $this->userWithRole('staff');
        $post = $writer->posts()->create(['title' => 'Kept', 'description' => 'D']);
        $writer->delete();

        $this->assertNull($post->fresh()->user_id);
        $this->actingAs($this->userWithRole('admin'))->get('/admin/posts')
            ->assertSee('Kept')->assertSee('Deleted user');
    }
}
