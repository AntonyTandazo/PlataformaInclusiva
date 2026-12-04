<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Identity\Enums\Role;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(PreventRequestForgery::class);
    }

    public function test_new_users_receive_the_learner_role_by_default(): void
    {
        Event::fake([Registered::class]);

        $this->post(route('register.store'), [
            'name' => 'Ana Pérez',
            'email' => 'ana@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('profile.edit'));

        $user = User::where('email', 'ana@example.com')->firstOrFail();

        $this->assertSame(Role::Learner, $user->role);
        $this->assertDatabaseHas('users', [
            'email' => 'ana@example.com',
            'role' => Role::Learner->value,
        ]);
    }

    public function test_registration_ignores_role_input(): void
    {
        Event::fake([Registered::class]);

        $this->post(route('register.store'), [
            'name' => 'Ana Pérez',
            'email' => 'ana@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect(route('profile.edit'));

        $user = User::where('email', 'ana@example.com')->firstOrFail();

        $this->assertSame(Role::Learner, $user->role);
        $this->assertFalse($user->isAdmin());
    }

    public function test_role_is_not_mass_assignable(): void
    {
        $user = new User;

        $this->assertFalse($user->isFillable('role'));
    }

    public function test_factory_defaults_to_the_learner_role(): void
    {
        $user = User::factory()->create();

        $this->assertSame(Role::Learner, $user->role);
    }

    public function test_factory_exposes_editor_and_admin_states(): void
    {
        $editor = User::factory()->editor()->create();
        $admin = User::factory()->admin()->create();

        $this->assertSame(Role::Editor, $editor->role);
        $this->assertSame(Role::Admin, $admin->role);
    }

    public function test_role_is_cast_to_an_enum(): void
    {
        $user = User::factory()->create([
            'role' => Role::Admin,
        ]);

        $this->assertInstanceOf(Role::class, $user->role);
        $this->assertSame(Role::Admin, $user->role);
    }

    public function test_user_role_helpers(): void
    {
        $learner = User::factory()->create();
        $editor = User::factory()->editor()->create();
        $admin = User::factory()->admin()->create();

        $this->assertTrue($learner->hasRole(Role::Learner));
        $this->assertTrue($learner->hasRole('learner'));
        $this->assertFalse($learner->hasRole(Role::Admin));
        $this->assertFalse($learner->hasRole('admin'));
        $this->assertFalse($learner->hasRole('unknown'));

        $this->assertFalse($learner->isAdmin());
        $this->assertFalse($learner->canManageContent());

        $this->assertFalse($editor->isAdmin());
        $this->assertTrue($editor->canManageContent());

        $this->assertTrue($admin->isAdmin());
        $this->assertTrue($admin->canManageContent());
    }
}
