<?php

namespace Tests\Feature;

use App\Models\Lesson;
use App\Models\User;
use App\Modules\Gamification\Actions\EvolvePetAction;
use App\Modules\Gamification\Actions\FeedPetAction;
use App\Modules\Gamification\Models\UserStat;
use Database\Seeders\CourseSeeder;
use Database\Seeders\PetSpeciesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetTest extends TestCase
{
    use RefreshDatabase;

    public function test_feed_pet_action_increases_happiness(): void
    {
        $this->seed(PetSpeciesSeeder::class);
        $user = User::factory()->create();
        $action = new FeedPetAction(new EvolvePetAction);

        $pet = $action->execute($user);

        $this->assertNotNull($pet);
        $this->assertEquals(65, $pet->happiness);
    }

    public function test_evolve_pet_action_upgrades_stage_on_xp(): void
    {
        $this->seed(PetSpeciesSeeder::class);
        $user = User::factory()->create();

        UserStat::create([
            'user_id' => $user->id,
            'total_xp' => 70,
            'level' => 3,
            'current_streak' => 1,
            'best_streak' => 1,
        ]);

        $feedAction = new FeedPetAction(new EvolvePetAction);
        $pet = $feedAction->execute($user);

        $this->assertEquals(3, $pet->stage);
    }

    public function test_wolf_wakes_at_exactly_fifty_xp(): void
    {
        $this->seed(PetSpeciesSeeder::class);
        $user = User::factory()->create();
        $stats = UserStat::create([
            'user_id' => $user->id,
            'total_xp' => 49,
            'level' => 1,
            'current_streak' => 1,
            'best_streak' => 1,
        ]);
        $evolve = new EvolvePetAction;
        $pet = (new FeedPetAction($evolve))->execute($user);
        $this->assertEquals(1, $pet->stage);

        $stats->update(['total_xp' => 50]);
        $evolve->execute($user);
        $this->assertEquals(2, $pet->refresh()->stage);
        $this->actingAs($user)->get('/mascota')->assertOk()->assertSee('Lobezno curioso');
    }

    public function test_pet_page_loads_successfully(): void
    {
        $this->seed(PetSpeciesSeeder::class);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/mascota');

        $response->assertStatus(200)->assertSee('Lobo Conecta')->assertSee('Lobezno dormido')->assertDontSee('Zorro');
        $response->assertViewIs('gamification.pet');
    }

    public function test_catalog_rewards_reach_the_last_two_wolf_stages(): void
    {
        $this->seed([PetSpeciesSeeder::class, CourseSeeder::class]);
        $user = User::factory()->create();
        $this->actingAs($user);
        $total = (int) Lesson::sum('xp_reward');
        $this->assertSame(91, $total);
        $stats = UserStat::create(['user_id' => $user->id, 'total_xp' => 69,
            'level' => 1, 'current_streak' => 1, 'best_streak' => 1]);

        foreach ([69 => 2, 70 => 3, 90 => 3, $total => 4] as $xp => $stage) {
            $stats->update(['total_xp' => $xp]);
            $this->get('/mascota')->assertOk()->assertSee($xp.' XP');
            $this->assertDatabaseHas('user_pets', ['user_id' => $user->id, 'stage' => $stage]);
        }
        $this->get('/mascota')->assertSee('¡Alcanzaste la última etapa!');
    }
}
