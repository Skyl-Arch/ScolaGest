<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentListTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_page_affiche_un_message_quand_il_n_y_a_aucun_etudiant(): void
    {
        $this->get('/etudiants')
            ->assertOk()
            ->assertSee('Aucun étudiant enregistré.');
    }

    public function test_la_page_liste_les_etudiants(): void
    {
        Student::factory()->create([
            'matricule' => 'UCAC000001',
            'nom' => 'ATANGANA',
            'prenom' => 'Paul',
            'date_naissance' => '2005-03-14',
        ]);

        $this->get('/etudiants')
            ->assertOk()
            ->assertSee('UCAC000001')
            ->assertSee('ATANGANA')
            ->assertSee('14/03/2005');
    }

    public function test_la_page_accepte_un_etudiant_sans_date_de_naissance(): void
    {
        Student::factory()->create([
            'matricule' => 'UCAC000002',
            'nom' => 'MBALLA',
            'date_naissance' => null,
        ]);

        $this->get('/etudiants')
            ->assertOk()
            ->assertSee('UCAC000002');
    }
}
