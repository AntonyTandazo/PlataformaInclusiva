<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Identity\Enums\Role;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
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
        ])->assertRedirect(route('verification.notice'));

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
        ])->assertRedirect(route('verification.notice'));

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

    public function test_learner_can_view_and_update_own_user_but_not_others(): void
    {
        $learner = User::factory()->create();
        $other = User::factory()->create();

        $this->assertTrue(Gate::forUser($learner)->allows('view', $learner));
        $this->assertTrue(Gate::forUser($learner)->allows('update', $learner));
        $this->assertFalse(Gate::forUser($learner)->allows('view', $other));
        $this->assertFalse(Gate::forUser($learner)->allows('update', $other));
    }

    public function test_learner_cannot_manage_users(): void
    {
        $learner = User::factory()->create();
        $other = User::factory()->create();

        $this->assertFalse(Gate::forUser($learner)->allows('viewAny', User::class));
        $this->assertFalse(Gate::forUser($learner)->allows('delete', $other));
        $this->assertFalse(Gate::forUser($learner)->allows('assignRole', $other));
    }

    public function test_editor_cannot_manage_users_but_can_manage_content(): void
    {
        $editor = User::factory()->editor()->create();
        $other = User::factory()->create();

        $this->assertFalse(Gate::forUser($editor)->allows('viewAny', User::class));
        $this->assertFalse(Gate::forUser($editor)->allows('delete', $other));
        $this->assertFalse(Gate::forUser($editor)->allows('assignRole', $other));
        $this->assertTrue(Gate::forUser($editor)->allows('manage-content'));
    }

    public function test_admin_can_view_and_update_any_user(): void
    {
        $admin = User::factory()->admin()->create();
        $other = User::factory()->create();

        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', User::class));
        $this->assertTrue(Gate::forUser($admin)->allows('view', $other));
        $this->assertTrue(Gate::forUser($admin)->allows('update', $other));
    }

    public function test_admin_cannot_delete_self_or_change_own_role(): void
    {
        $admin = User::factory()->admin()->create();

        $this->assertFalse(Gate::forUser($admin)->allows('delete', $admin));
        $this->assertFalse(Gate::forUser($admin)->allows('assignRole', $admin));
    }

    public function test_admin_can_delete_and_assign_role_to_other_users(): void
    {
        $admin = User::factory()->admin()->create();
        $other = User::factory()->create();

        $this->assertTrue(Gate::forUser($admin)->allows('delete', $other));
        $this->assertTrue(Gate::forUser($admin)->allows('assignRole', $other));
    }

    public function test_manage_content_gate_depends_on_role(): void
    {
        $learner = User::factory()->create();
        $editor = User::factory()->editor()->create();
        $admin = User::factory()->admin()->create();

        $this->assertFalse(Gate::forUser($learner)->allows('manage-content'));
        $this->assertTrue(Gate::forUser($editor)->allows('manage-content'));
        $this->assertTrue(Gate::forUser($admin)->allows('manage-content'));
    }

    public function test_guests_are_denied_user_policy_and_manage_content(): void
    {
        $this->assertFalse(Gate::forUser(null)->allows('viewAny', User::class));
        $this->assertFalse(Gate::forUser(null)->allows('manage-content'));
    }
}
