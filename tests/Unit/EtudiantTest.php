<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Etudiant;
use Tests\TestCase;

class EtudiantTest extends TestCase
{
    public function test_nom_complet_et_normalisation(): void
    {
        $e = new Etudiant();
        $e->prenom = ' awa ';
        $e->nom = 'NDIAYE';
        $e->email = '  Awa.Ndiaye@ISI.sn ';

        $this->assertSame('Awa Ndiaye', $e->nom_complet);
        $this->assertSame('awa.ndiaye@isi.sn', $e->email);
    }
}
