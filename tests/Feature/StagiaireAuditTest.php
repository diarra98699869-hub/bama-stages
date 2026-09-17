<?php

namespace Tests\Feature;

use App\Models\Candidature;
use App\Models\Offre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StagiaireAuditTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test 1: Dashboard Stagiaire - BD vide
     */
    public function test_stagiaire_dashboard_empty()
    {
        $stagiaire = User::factory()->create(['role_user' => 'Stagiaire']);
        
        $response = $this->actingAs($stagiaire)
            ->get('/stagiaire/dashboard');

        $response->assertStatus(200);
        $response->assertViewIs('stagiaire.dashboard');
        
        $stats = $response->viewData('stats');
        $this->assertEquals(0, $stats['total']);
        $this->assertEquals(0, $stats['acceptee']);
        $this->assertEquals(0, $stats['attente']);
        $this->assertEquals(0, $stats['sauv']); // Placeholder hardcodé
    }

    /**
     * Test 2: Dashboard Stagiaire - avec données
     */
    public function test_stagiaire_dashboard_with_data()
    {
        $stagiaire = User::factory()->create(['role_user' => 'Stagiaire']);
        $offre1 = Offre::factory()->create();
        $offre2 = Offre::factory()->create();
        
        Candidature::factory()->create([
            'stagiaire_id' => $stagiaire->id,
            'offre_id' => $offre1->id,
            'statut_cand' => 'en_attente',
        ]);
        
        Candidature::factory()->create([
            'stagiaire_id' => $stagiaire->id,
            'offre_id' => $offre2->id,
            'statut_cand' => 'acceptee',
        ]);
        
        $response = $this->actingAs($stagiaire)
            ->get('/stagiaire/dashboard');

        $stats = $response->viewData('stats');
        $this->assertEquals(2, $stats['total']);
        $this->assertEquals(1, $stats['acceptee']);
        $this->assertEquals(1, $stats['attente']);
    }

    /**
     * Test 3: Recherche offres - BD vide
     */
    public function test_recherche_offres_empty()
    {
        $stagiaire = User::factory()->create(['role_user' => 'Stagiaire']);
        
        $response = $this->actingAs($stagiaire)
            ->get('/stagiaire/recherche');

        $response->assertStatus(200);
        $response->assertViewIs('stagiaire.recherche');
        $this->assertCount(0, $response->viewData('offres'));
    }

    /**
     * Test 4: Recherche offres - affiche résultats
     */
    public function test_recherche_offres_lists_results()
    {
        $stagiaire = User::factory()->create(['role_user' => 'Stagiaire']);
        Offre::factory(3)->create(['titre_offre' => 'Développeur Web']);
        Offre::factory(2)->create(['titre_offre' => 'Designer UI/UX']);
        
        $response = $this->actingAs($stagiaire)
            ->get('/stagiaire/recherche');

        // Pagination par défaut = 9 par page
        $this->assertCount(5, $response->viewData('offres'));
    }

    /**
     * Test 5: Recherche offres - filtrage par query
     */
    public function test_recherche_offres_filter_by_query()
    {
        $stagiaire = User::factory()->create(['role_user' => 'Stagiaire']);
        Offre::factory()->create(['titre_offre' => 'Développeur Web', 'desc_offre' => 'Excellent offre']);
        Offre::factory()->create(['titre_offre' => 'Designer', 'desc_offre' => 'Design UI/UX']);
        Offre::factory()->create(['titre_offre' => 'Manager', 'desc_offre' => 'Pas de web ici']);
        
        $response = $this->actingAs($stagiaire)
            ->get('/stagiaire/recherche?q=Designer');

        $offres = $response->viewData('offres');
        $this->assertCount(1, $offres);
    }

    /**
     * Test 6: Mes candidatures - BD vide
     */
    public function test_mes_candidatures_empty()
    {
        $stagiaire = User::factory()->create(['role_user' => 'Stagiaire']);
        
        $response = $this->actingAs($stagiaire)
            ->get('/stagiaire/candidatures');

        $response->assertStatus(200);
        $response->assertViewIs('stagiaire.candidatures');
        $this->assertCount(0, $response->viewData('candidatures'));
    }

    /**
     * Test 7: Mes candidatures - affiche candidatures
     */
    public function test_mes_candidatures_shows_list()
    {
        $stagiaire = User::factory()->create(['role_user' => 'Stagiaire']);
        $offre = Offre::factory()->create();
        
        Candidature::factory()->create([
            'stagiaire_id' => $stagiaire->id,
            'offre_id' => $offre->id,
        ]);
        
        $response = $this->actingAs($stagiaire)
            ->get('/stagiaire/candidatures');

        $this->assertCount(1, $response->viewData('candidatures'));
    }

    /**
     * Test 8: Postuler à une offre - succès
     */
    public function test_postuler_success()
    {
        $stagiaire = User::factory()->create(['role_user' => 'Stagiaire']);
        $offre = Offre::factory()->create();
        
        $response = $this->actingAs($stagiaire)
            ->post("/stagiaire/offres/{$offre->id}/postuler");

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Candidature envoyée avec succès !');
        
        $this->assertDatabaseHas('candidatures', [
            'stagiaire_id' => $stagiaire->id,
            'offre_id' => $offre->id,
            'statut_cand' => 'en_attente',
        ]);
    }

    /**
     * Test 9: Postuler - candidature déjà existe
     */
    public function test_postuler_duplicate_prevented()
    {
        $stagiaire = User::factory()->create(['role_user' => 'Stagiaire']);
        $offre = Offre::factory()->create();
        
        // Première candidature
        $this->actingAs($stagiaire)
            ->post("/stagiaire/offres/{$offre->id}/postuler");
        
        // Deuxième candidature (doublon)
        $response = $this->actingAs($stagiaire)
            ->post("/stagiaire/offres/{$offre->id}/postuler");

        $response->assertSessionHas('info', 'Vous avez déjà postulé à cette offre.');
        
        // Vérifier une seule candidature en BD
        $this->assertEquals(1, Candidature::where('stagiaire_id', $stagiaire->id)
            ->where('offre_id', $offre->id)->count());
    }

    /**
     * Test 10: Profil Stagiaire - affiche données
     */
    public function test_profil_affiche_donnees()
    {
        $stagiaire = User::factory()->create([
            'role_user' => 'Stagiaire',
            'name' => 'Jean Dupont',
            'email' => 'jean@example.com',
            'universite' => 'Université Paris 1',
            'filiere' => 'Informatique',
        ]);
        
        $response = $this->actingAs($stagiaire)
            ->get('/stagiaire/profil');

        $response->assertStatus(200);
        $response->assertSee('Jean Dupont');
        $response->assertSee('jean@example.com');
    }

    /**
     * Test 11: Mettre à jour profil Stagiaire
     */
    public function test_update_profil_stagiaire()
    {
        $stagiaire = User::factory()->create(['role_user' => 'Stagiaire']);
        
        $response = $this->actingAs($stagiaire)
            ->patch('/stagiaire/profil', [
                'name' => 'Nouveau Nom',
                'email' => 'nouveau@example.com',
                'universite' => 'Nouvelle Université',
                'competences' => 'PHP, Laravel, JavaScript',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Profil mis à jour avec succès !');
        
        $this->assertDatabaseHas('users', [
            'id' => $stagiaire->id,
            'name' => 'Nouveau Nom',
            'email' => 'nouveau@example.com',
            'competences' => 'PHP, Laravel, JavaScript',
        ]);
    }

    /**
     * Test 12: Upload CV
     */
    public function test_upload_cv()
    {
        $stagiaire = User::factory()->create(['role_user' => 'Stagiaire']);
        
        // Créer un fichier test PDF
        $file = \Illuminate\Http\UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf');
        
        $response = $this->actingAs($stagiaire)
            ->post('/stagiaire/cv/upload', [
                'cv' => $file,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'CV importé avec succès !');
        
        // Vérifier que cv_path est défini en BD
        $this->assertNotNull($stagiaire->fresh()->cv_path);
    }

    /**
     * Test 13: Supprimer CV
     */
    public function test_delete_cv()
    {
        $stagiaire = User::factory()->create([
            'role_user' => 'Stagiaire',
            'cv_path' => 'cvs/test.pdf',
        ]);
        
        $response = $this->actingAs($stagiaire)
            ->delete('/stagiaire/cv');

        $response->assertRedirect();
        $response->assertSessionHas('success', 'CV supprimé avec succès.');
        
        $this->assertNull($stagiaire->fresh()->cv_path);
    }

    /**
     * Test 14: Sauvegardes - placeholder vide
     */
    public function test_sauvegardes_placeholder()
    {
        $stagiaire = User::factory()->create(['role_user' => 'Stagiaire']);
        
        $response = $this->actingAs($stagiaire)
            ->get('/stagiaire/sauvegardes');

        $response->assertStatus(200);
        $response->assertViewIs('stagiaire.sauvegardes');
        
        // Vérifier que c'est vide (pas implémenté)
        $this->assertCount(0, $response->viewData('offres'));
    }

    /**
     * Test 15: Notifications - vide par défaut
     */
    public function test_notifications_empty_by_default()
    {
        $stagiaire = User::factory()->create(['role_user' => 'Stagiaire']);
        
        $response = $this->actingAs($stagiaire)
            ->get('/stagiaire/notifications');

        $response->assertStatus(200);
        $response->assertViewIs('stagiaire.notifications');
        
        // Vérifier que c'est vide
        $this->assertCount(0, $response->viewData('notifications'));
    }

    /**
     * Test 16: Paramètres Stagiaire - affiche formulaire
     */
    public function test_parametres_stagiaire()
    {
        $stagiaire = User::factory()->create([
            'role_user' => 'Stagiaire',
            'email' => 'stagiaire@example.com',
            'telephone' => '06 12 34 56 78',
        ]);
        
        $response = $this->actingAs($stagiaire)
            ->get('/stagiaire/parametres');

        $response->assertStatus(200);
        $response->assertSee('stagiaire@example.com');
    }

    /**
     * Test 17: Mettre à jour paramètres email/téléphone
     */
    public function test_update_parametres_stagiaire()
    {
        $stagiaire = User::factory()->create(['role_user' => 'Stagiaire']);
        
        $response = $this->actingAs($stagiaire)
            ->patch('/stagiaire/parametres', [
                'email' => 'nouveau@example.com',
                'telephone' => '07 99 88 77 66',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Informations mises à jour.');
        
        $this->assertDatabaseHas('users', [
            'id' => $stagiaire->id,
            'email' => 'nouveau@example.com',
            'telephone' => '07 99 88 77 66',
        ]);
    }

    /**
     * Test 18: Changer mot de passe Stagiaire
     */
    public function test_change_password_stagiaire()
    {
        $stagiaire = User::factory()->create([
            'role_user' => 'Stagiaire',
            'password' => bcrypt('ancienMotDePasse'),
        ]);
        
        $response = $this->actingAs($stagiaire)
            ->patch('/stagiaire/password', [
                'current_password' => 'ancienMotDePasse',
                'password' => 'NouveauMotDePasse123',
                'password_confirmation' => 'NouveauMotDePasse123',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Mot de passe modifié avec succès.');
    }

    /**
     * Test 19: Changer mot de passe - ancien mot de passe incorrect
     */
    public function test_change_password_wrong_current()
    {
        $stagiaire = User::factory()->create([
            'role_user' => 'Stagiaire',
            'password' => bcrypt('bonMotDePasse'),
        ]);
        
        $response = $this->actingAs($stagiaire)
            ->patch('/stagiaire/password', [
                'current_password' => 'mauvaisMotDePasse',
                'password' => 'NouveauMotDePasse123',
                'password_confirmation' => 'NouveauMotDePasse123',
            ]);

        $response->assertSessionHasErrors('current_password');
    }

    /**
     * Test 20: Accès Stagiaire - seul rôle correct autorisé
     */
    public function test_stagiaire_access_control()
    {
        $entreprise = User::factory()->create(['role_user' => 'Entreprise']);
        
        // Entreprise essaie d'accéder au dashboard Stagiaire
        $response = $this->actingAs($entreprise)
            ->get('/stagiaire/dashboard');

        // Devrait être redirigé
        $response->assertStatus(302);
    }
}
