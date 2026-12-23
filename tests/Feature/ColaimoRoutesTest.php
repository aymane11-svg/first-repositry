<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ColaimoRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_and_api_links_are_distinct(): void
    {
        foreach (['collectes', 'fournisseurs'] as $resource) {
            $this->assertSame("/$resource", route("$resource.index", [], false));
            $this->assertSame("/api/$resource", route("api.$resource.index", [], false));
        }
    }

    public function test_quality_stats_require_authentication_and_support_web_sessions(): void
    {
        $this->getJson('/api/quality/stats')->assertUnauthorized();
        $this->actingAs(User::factory()->create())->getJson('/api/quality/stats')->assertOk();
    }

    public function test_mobile_json_with_a_bearer_token(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->withToken($admin->createToken('test')->plainTextToken);
        $this->getJson('/api/quality/stats')->assertOk()->assertJsonStructure(['data']);
        $supplier = $this->postJson('/api/fournisseurs', [
            'nom' => 'Test Farm', 'telephone' => '0600000000', 'adresse' => 'Oujda',
        ])->assertCreated()->assertJsonStructure(['id'])->json('id');
        $this->getJson('/api/fournisseurs')->assertOk()->assertJsonPath('0.id', $supplier);
        $this->postJson('/api/collectes', [
            'fournisseur_id' => $supplier, 'quantite' => 10, 'qualite' => 'Good', 'date' => '2026-01-01',
        ])->assertCreated()->assertJsonStructure(['id', 'fournisseur']);
        $this->getJson('/api/collectes?date=2026-01-01')->assertOk()->assertJsonPath('0.fournisseur.id', $supplier);
        $this->getJson('/api/collectes?date=2026-01-02')->assertOk()->assertExactJson([]);
    }
}
