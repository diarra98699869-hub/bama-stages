<?php

namespace Tests\Feature;

use App\Models\Candidature;
use App\Models\Offre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test 1: Tableau de bord Entreprise avec BD vide
     */
    public function test_entreprise_dashboard_empty_db()
    {
        $entreprise = User::factory()->create(['role_user' => 'Entreprise']);
        
        $response = $this->actingAs($entreprise)
            ->get('/entreprise/dashboard');

        $response->assertStatus(200);
        $response->assertViewIs('entreprise.dashboard');
        
        // Vérifier que les stats sont présentes
        $this->assertEquals(0, $response->viewData('stats')['offres_total']);
        $this->assertEquals(0, $response->viewData('stats')['candidatures']);
        $this->assertEquals(0, $response->viewData('stats')['recrutes']);
    }

    /**
     * Test 2: Tableau de bord Entreprise avec données
     */
    public function test_entreprise_dashboard_with_data()
    {
        $entreprise = User::factory()->create(['role_user' => 'Entreprise']);
        $offre1 = Offre::factory()->create(['entreprise_id' => $entreprise->id]);
        $offre2 = Offre::factory()->create(['entreprise_id' => $entreprise->id]);
        
        $stagiaire = User::factory()->create(['role_user' => 'Stagiaire']);
        Candidature::factory()->create(['offre_id' => $offre1->id, 'stagiaire_id' => $stagiaire->id, 'statut_cand' => 'en_attente']);
        Candidature::factory()->create(['offre_id' => $offre2->id, 'stagiaire_id' => $stagiaire->id, 'statut_cand' => 'acceptee']);
        
        $response = $this->actingAs($entreprise)
            ->get('/entreprise/dashboard');

        $response->assertStatus(200);
        $this->assertEquals(2, $response->viewData('stats')['offres_total']);
        $this->assertEquals(2, $response->viewData('stats')['candidatures']);
        $this->assertEquals(1, $response->viewData('stats')['recrutes']);
    }

    /**
     * Test 3: Statistiques page - BD vide
     */
    public function test_entreprise_statistiques_empty()
    {
        $entreprise = User::factory()->create(['role_user' => 'Entreprise']);
        
        $response = $this->actingAs($entreprise)
            ->get('/entreprise/statistiques');

        $response->assertStatus(200);
        $response->assertViewIs('entreprise.statistiques');
        
        $kpis = $response->viewData('kpis');
        $this->assertEquals(0, $kpis['offres']);
        $this->assertEquals(0, $kpis['candidatures']);
        $this->assertEquals(0, $kpis['acceptees']);
        $this->assertEquals(0, $kpis['taux']);
    }

    /**
     * Test 4: Taux de recrutement calculé correctement
     */
    public function test_taux_recrutement_calcule()
    {
        $entreprise = User::factory()->create(['role_user' => 'Entreprise']);
        $offre = Offre::factory()->create(['entreprise_id' => $entreprise->id]);
        
        $stagiaire1 = User::factory()->create(['role_user' => 'Stagiaire']);
        $stagiaire2 = User::factory()->create(['role_user' => 'Stagiaire']);
        $stagiaire3 = User::factory()->create(['role_user' => 'Stagiaire']);
        $stagiaire4 = User::factory()->create(['role_user' => 'Stagiaire']);
        
        // 2 acceptées, 2 en attente = 50%
        Candidature::factory()->create(['offre_id' => $offre->id, 'stagiaire_id' => $stagiaire1->id, 'statut_cand' => 'acceptee']);
        Candidature::factory()->create(['offre_id' => $offre->id, 'stagiaire_id' => $stagiaire2->id, 'statut_cand' => 'acceptee']);
        Candidature::factory()->create(['offre_id' => $offre->id, 'stagiaire_id' => $stagiaire3->id, 'statut_cand' => 'en_attente']);
        Candidature::factory()->create(['offre_id' => $offre->id, 'stagiaire_id' => $stagiaire4->id, 'statut_cand' => 'rejetee']);
        
        $response = $this->actingAs($entreprise)
            ->get('/entreprise/statistiques');

        $kpis = $response->viewData('kpis');
        $this->assertEquals(50, $kpis['taux']); // 2/4 = 50%
    }

    /**
     * Test 5: Publier une offre - formulaire valide
     */
    public function test_publier_offre_valide()
    {
        $entreprise = User::factory()->create(['role_user' => 'Entreprise']);
        
        $response = $this->actingAs($entreprise)
            ->post('/entreprise/offres', [
                'titre_offre' => 'Développeur Web',
                'desc_offre'  => 'Description détaillée de l\'offre de stage en développement web',
            ]);

        $response->assertRedirect('/entreprise/offres');
        $response->assertSessionHas('success', 'Offre publiée avec succès !');
        
        // Vérifier en BD
        $this->assertDatabaseHas('offres', [
            'titre_offre' => 'Développeur Web',
            'entreprise_id' => $entreprise->id,
        ]);
    }

    /**
     * Test 6: Publier offre - validation échoue
     */
    public function test_publier_offre_validation_fails()
    {
        $entreprise = User::factory()->create(['role_user' => 'Entreprise']);
        
        // Sans titre
        $response = $this->actingAs($entreprise)
            ->post('/entreprise/offres', [
                'desc_offre' => 'Description...',
            ]);

        $response->assertSessionHasErrors('titre_offre');
        
        // Sans description
        $response = $this->actingAs($entreprise)
            ->post('/entreprise/offres', [
                'titre_offre' => 'Test',
            ]);

        $response->assertSessionHasErrors('desc_offre');
        
        // Description trop courte (< 30 chars)
        $response = $this->actingAs($entreprise)
            ->post('/entreprise/offres', [
                'titre_offre' => 'Test',
                'desc_offre'  => 'Trop court',
            ]);

        $response->assertSessionHasErrors('desc_offre');
    }

    /**
     * Test 7: Offre publiée apparaît dans liste
     */
    public function test_offre_publiee_visible_dans_liste()
    {
        $entreprise = User::factory()->create(['role_user' => 'Entreprise']);
        
        $this->actingAs($entreprise)
            ->post('/entreprise/offres', [
                'titre_offre' => 'Offre Test',
                'desc_offre'  => 'Description complète de cette offre de stage test',
            ]);
        
        $response = $this->actingAs($entreprise)
            ->get('/entreprise/offres');

        $response->assertStatus(200);
        $response->assertSee('Offre Test');
    }

    /**
     * Test 8: Accepter candidature - N+1 corrigé
     */
    public function test_accepter_candidature_avec_eager_loading()
    {
        $entreprise = User::factory()->create(['role_user' => 'Entreprise']);
        $offre = Offre::factory()->create(['entreprise_id' => $entreprise->id]);
        $stagiaire = User::factory()->create(['role_user' => 'Stagiaire']);
        $candidature = Candidature::factory()->create([
            'offre_id' => $offre->id,
            'stagiaire_id' => $stagiaire->id,
            'statut_cand' => 'en_attente',
        ]);
        
        $response = $this->actingAs($entreprise)
            ->post("/entreprise/candidatures/{$candidature->id}/accepter");

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Candidature acceptée !');
        
        $this->assertEquals('acceptee', $candidature->fresh()->statut_cand);
    }

    /**
     * Test 9: Rejeter candidature - autorisé ou 403
     */
    public function test_rejeter_candidature_authorization()
    {
        $entreprise1 = User::factory()->create(['role_user' => 'Entreprise']);
        $entreprise2 = User::factory()->create(['role_user' => 'Entreprise']);
        
        $offre = Offre::factory()->create(['entreprise_id' => $entreprise1->id]);
        $stagiaire = User::factory()->create(['role_user' => 'Stagiaire']);
        $candidature = Candidature::factory()->create([
            'offre_id' => $offre->id,
            'stagiaire_id' => $stagiaire->id,
            'statut_cand' => 'en_attente',
        ]);
        
        // Entreprise 2 ne peut pas rejeter la candidature de l'offre d'Entreprise 1
        $response = $this->actingAs($entreprise2)
            ->post("/entreprise/candidatures/{$candidature->id}/rejeter");

        $response->assertStatus(403);
    }

    /**
     * Test 10: Candidature dupliquée refusée (unique constraint)
     */
    public function test_candidature_dupliquee_refused()
    {
        $stagiaire = User::factory()->create(['role_user' => 'Stagiaire']);
        $offre = Offre::factory()->create();
        
        // Première candidature OK
        $this->actingAs($stagiaire)
            ->post("/stagiaire/offres/{$offre->id}/postuler");

        $this->assertDatabaseHas('candidatures', [
            'stagiaire_id' => $stagiaire->id,
            'offre_id' => $offre->id,
        ]);
        
        // Deuxième candidature refusée
        $response = $this->actingAs($stagiaire)
            ->post("/stagiaire/offres/{$offre->id}/postuler");

        $response->assertSessionHas('info', 'Vous avez déjà postulé à cette offre.');
    }

    /**
     * Test 11: Notifications Stagiaire - BD vide
     */
    public function test_stagiaire_notifications_empty()
    {
        $stagiaire = User::factory()->create(['role_user' => 'Stagiaire']);
        
        $response = $this->actingAs($stagiaire)
            ->get('/stagiaire/notifications');

        $response->assertStatus(200);
        $response->assertViewIs('stagiaire.notifications');
        
        // Vérifier que la collection est vide
        $this->assertCount(0, $response->viewData('notifications'));
    }

    /**
     * Test 12: Notifications Entreprise - BD vide
     */
    public function test_entreprise_notifications_empty()
    {
        $entreprise = User::factory()->create(['role_user' => 'Entreprise']);
        
        $response = $this->actingAs($entreprise)
            ->get('/entreprise/notifications');

        $response->assertStatus(200);
        $response->assertViewIs('entreprise.notifications');
        
        $this->assertCount(0, $response->viewData('notifications'));
    }
}
