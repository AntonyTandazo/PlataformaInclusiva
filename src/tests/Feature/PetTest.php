<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Gamification\Actions\EvolvePetAction;
use App\Modules\Gamification\Actions\FeedPetAction;
use App\Modules\Gamification\Models\UserStat;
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
            'total_xp' => 200, // Reaches stage 3 threshold (150 XP)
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
}
