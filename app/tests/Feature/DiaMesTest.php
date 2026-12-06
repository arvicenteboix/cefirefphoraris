<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Comprova l'endpoint de lote /dia_mes/{any}/{mes} que substitueix les
 * 14 peticions individuals (dia_tot) que feia la vista d'horari.
 */
class DiaMesTest extends TestCase
{
    use RefreshDatabase;

    protected function usuari(): User
    {
        $usuari = new User();
        $usuari->id = 1;
        $usuari->name = 'Administrador';
        $usuari->email = 'admin@admin';
        $usuari->password = bcrypt('CHANGE_ME');
        $usuari->Perfil = 1;
        $usuari->save();

        return $usuari;
    }

    public function test_requereix_autenticacio(): void
    {
        $this->get('/dia_mes/2026/12')->assertRedirect('/login');
    }

    public function test_retorna_tots_els_dies_del_mes(): void
    {
        $usuari = $this->usuari();

        $usuari->cefire()->forceCreate([
            'data' => '2026-12-02',
            'inici' => '09:00:00',
            'fi' => '13:00:00',
        ]);
        $usuari->cefire()->forceCreate([
            'data' => '2026-12-02',
            'inici' => '17:00:00',
            'fi' => '20:00:00',
        ]);
        $usuari->compensa()->forceCreate([
            'data' => '2026-12-03',
            'inici' => '09:00:00',
            'fi' => '11:00:00',
            'motiu' => 'Prova',
            'confirmat' => 1,
        ]);

        $response = $this->actingAs($usuari)->getJson('/dia_mes/2026/12');

        $response->assertOk();
        $dades = $response->json();

        // Tots els dies del mes
        $this->assertCount(31, $dades);
        $this->assertArrayHasKey('2026-12-01', $dades);
        $this->assertArrayHasKey('2026-12-31', $dades);

        // Matí i vesprada
        $this->assertArrayHasKey('m', $dades['2026-12-02']);
        $this->assertArrayHasKey('v', $dades['2026-12-02']);

        // El fitxatge de matí va al torn de matí i el de vesprada al de vesprada
        $this->assertCount(1, $dades['2026-12-02']['m']['cefire']);
        $this->assertCount(1, $dades['2026-12-02']['v']['cefire']);
        $this->assertSame('09:00:00', $dades['2026-12-02']['m']['cefire'][0]['inici']);
        $this->assertSame('17:00:00', $dades['2026-12-02']['v']['cefire'][0]['inici']);

        // La compensació només apareix el dia corresponent
        $this->assertCount(1, $dades['2026-12-03']['m']['compensa']);
        $this->assertCount(0, $dades['2026-12-04']['m']['compensa']);

        // Les vacances oficials sempre hi són (0 o 1)
        $this->assertSame(0, $dades['2026-12-02']['m']['vac_oficials']);
    }

    public function test_rechaza_fechas_invalidas(): void
    {
        $usuari = $this->usuari();

        $this->actingAs($usuari)->getJson('/dia_mes/2026/13')->assertStatus(422);
        $this->actingAs($usuari)->getJson('/dia_mes/1990/1')->assertStatus(422);
    }
}

