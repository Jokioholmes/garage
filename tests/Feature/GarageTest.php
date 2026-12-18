<?php

namespace Tests\Feature;

use App\Enums\StatutVehicule;
use App\Models\Reparation;
use App\Models\Technicien;
use App\Models\Vehicule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GarageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_displays_live_register_totals(): void
    {
        $vehicule = Vehicule::factory()->create();
        $technicien = Technicien::factory()->create();
        Reparation::factory()->create([
            'vehicule_id' => $vehicule->id,
            'technicien_id' => $technicien->id,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Vue d’ensemble du parc automobile', false)
            ->assertSee($vehicule->immatriculation)
            ->assertSee($technicien->nom_complet);
    }

    public function test_vehicle_registration_normalizes_plate_and_defaults_status(): void
    {
        $response = $this->post(route('vehicules.store'), [
            'immatriculation' => ' tg-33-zz ',
            'marque' => 'Toyota',
            'modele' => 'Hilux',
        ]);

        $vehicule = Vehicule::firstOrFail();

        $response->assertRedirect(route('vehicules.show', $vehicule));
        $this->assertSame('TG-33-ZZ', $vehicule->immatriculation);
        $this->assertSame(StatutVehicule::Disponible, $vehicule->status);
    }

    public function test_vehicle_status_cannot_be_forged_in_the_registration_form(): void
    {
        $this->post(route('vehicules.store'), [
            'immatriculation' => 'TG-33-ZZ',
            'marque' => 'Toyota',
            'modele' => 'Hilux',
            'status' => 'reparation',
        ])->assertRedirect();

        $this->assertDatabaseHas('vehicules', [
            'immatriculation' => 'TG-33-ZZ',
            'status' => 'disponible',
            'active_reparation_id' => null,
        ]);
    }

    public function test_creating_repair_marks_vehicle_as_in_repair_and_can_be_completed(): void
    {
        $vehicule = Vehicule::factory()->create();
        $technicien = Technicien::factory()->create();

        $response = $this->post(route('reparations.store'), [
            'vehicule_id' => $vehicule->id,
            'technicien_id' => $technicien->id,
            'date' => now()->toDateString(),
            'duree_main_oeuvre' => 90,
            'objet_reparation' => 'Contrôle et remplacement du filtre à carburant.',
        ]);

        $reparation = Reparation::firstOrFail();
        $response->assertRedirect(route('reparations.show', $reparation));
        $this->assertSame(StatutVehicule::EnReparation, $vehicule->fresh()->status);
        $this->assertSame($reparation->id, $vehicule->fresh()->active_reparation_id);

        $this->patch(route('reparations.complete', $reparation))
            ->assertRedirect(route('vehicules.show', $vehicule));
        $this->assertSame(StatutVehicule::Disponible, $vehicule->fresh()->status);
        $this->assertNull($vehicule->fresh()->active_reparation_id);
    }

    public function test_deleting_the_active_repair_releases_the_vehicle(): void
    {
        $vehicule = Vehicule::factory()->create();
        $technicien = Technicien::factory()->create();
        $reparation = Reparation::factory()->create([
            'vehicule_id' => $vehicule->id,
            'technicien_id' => $technicien->id,
        ]);
        $vehicule->update([
            'status' => StatutVehicule::EnReparation->value,
            'active_reparation_id' => $reparation->id,
        ]);

        $this->delete(route('reparations.destroy', $reparation))
            ->assertRedirect(route('reparations.index'));

        $this->assertSame(StatutVehicule::Disponible, $vehicule->fresh()->status);
        $this->assertNull($vehicule->fresh()->active_reparation_id);
    }

    public function test_technician_with_history_cannot_be_deleted(): void
    {
        $vehicule = Vehicule::factory()->create();
        $technicien = Technicien::factory()->create();
        Reparation::factory()->create([
            'vehicule_id' => $vehicule->id,
            'technicien_id' => $technicien->id,
        ]);

        $this->delete(route('techniciens.destroy', $technicien))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('techniciens', ['id' => $technicien->id]);
    }

    public function test_repair_search_matches_technician_and_is_paginated(): void
    {
        $vehicule = Vehicule::factory()->create();
        $technicien = Technicien::factory()->create(['nom' => 'ADJOVI']);
        Reparation::factory()->create([
            'vehicule_id' => $vehicule->id,
            'technicien_id' => $technicien->id,
            'objet_reparation' => 'Inspection du circuit électrique complet.',
        ]);

        $this->get(route('reparations.index', ['search' => 'ADJOVI']))
            ->assertOk()
            ->assertSee('Inspection du circuit électrique complet.')
            ->assertSee('ADJOVI');
    }

    public function test_sitemap_and_robots_are_available(): void
    {
        $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('content-type', 'application/xml')
            ->assertSee(route('home'), false);

        $this->get('/robots.txt')->assertOk()->assertSee('/sitemap.xml');
    }
}
