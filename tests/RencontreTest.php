<?php
use PHPUnit\Framework\TestCase;

class RencontreTest extends TestCase
{
    public function testAfficheADomicile(): void
    {
        $rencontre = new Rencontre(1, 1, 'U15 A', '2026-11-29 15:00:00', 'FC Metz', 'Stade Marcel-Picot', true);

        $this->assertSame('U15 A - FC Metz', $rencontre->getAffiche());
    }

    public function testAfficheALExterieur(): void
    {
        $rencontre = new Rencontre(2, 1, 'U15 A', '2026-12-06 15:00:00', 'SAS Épinal', 'Épinal', false);

        $this->assertSame('SAS Épinal - U15 A', $rencontre->getAffiche());
    }

    public function testUnJoueurNePeutRepondreQuePresentOuAbsent(): void
    {
        $this->assertTrue(Convocation::reponseValide('present'));
        $this->assertTrue(Convocation::reponseValide('absent'));

        $this->assertFalse(Convocation::reponseValide('en_attente'));
        $this->assertFalse(Convocation::reponseValide('peut-etre'));
    }

    public function testNouvelleConvocationEnAttente(): void
    {
        $convocation = new Convocation(1, 1, 3, Convocation::STATUT_EN_ATTENTE);

        $this->assertTrue($convocation->estEnAttente());
        $this->assertSame('En attente', $convocation->getLibelleStatut());
    }

    public function testSaisonContientUneDate(): void
    {
        $saison = new Saison(1, '2026-2027', '2026-07-01', '2027-06-30');

        $this->assertTrue($saison->contientDate('2026-07-01'));
        $this->assertTrue($saison->contientDate('2027-01-15'));
        $this->assertFalse($saison->contientDate('2027-07-01'));
    }
}
