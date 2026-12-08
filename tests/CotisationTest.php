<?php
use PHPUnit\Framework\TestCase;

class CotisationTest extends TestCase
{
    public function testLibelleDuStatut(): void
    {
        $cotisation = new Cotisation(1, 3, 1, 120.0, Cotisation::STATUT_EN_RETARD);

        $this->assertSame('En retard', $cotisation->getLibelleStatut());
        $this->assertFalse($cotisation->estPayee());
    }

    public function testCotisationPayee(): void
    {
        $cotisation = new Cotisation(1, 3, 1, 120.0, Cotisation::STATUT_PAYEE);

        $this->assertTrue($cotisation->estPayee());
        $this->assertSame(120.0, $cotisation->getMontantDu());
    }

    public function testSeulsLesStatutsConnusSontAcceptes(): void
    {
        $this->assertTrue(Cotisation::statutValide('a_payer'));
        $this->assertTrue(Cotisation::statutValide('payee'));
        $this->assertTrue(Cotisation::statutValide('en_retard'));

        $this->assertFalse(Cotisation::statutValide('gratuit'));
        $this->assertFalse(Cotisation::statutValide(''));
    }
}
