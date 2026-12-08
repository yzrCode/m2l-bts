<?php
use PHPUnit\Framework\TestCase;

class LicencieTest extends TestCase
{
    public function testUnLicencieEstUnUtilisateurAvecLeRoleLicencie(): void
    {
        $licencie = new Licencie(3, 'Lucas', 'Martin', 'lucas.martin@asnl.test');

        $this->assertInstanceOf(Utilisateur::class, $licencie);
        $this->assertSame(Utilisateur::ROLE_LICENCIE, $licencie->getRole());
        $this->assertSame('Licencié', $licencie->getLibelleRole());
        $this->assertTrue($licencie->estActif());
    }

    public function testNomComplet(): void
    {
        $licencie = new Licencie(3, 'Lucas', 'Martin', 'lucas.martin@asnl.test');

        $this->assertSame('Lucas Martin', $licencie->getNomComplet());
    }

    public function testAgeCalculeALaDateDonnee(): void
    {
        $licencie = new Licencie(3, 'Lucas', 'Martin', 'lucas.martin@asnl.test');
        $licencie->setDateNaissance('2012-03-14');

        // La veille de l'anniversaire, le joueur a encore 13 ans.
        $this->assertSame(13, $licencie->getAge(new DateTime('2026-03-13')));
        // Le jour de l'anniversaire, il a 14 ans.
        $this->assertSame(14, $licencie->getAge(new DateTime('2026-03-14')));
    }

    public function testAgeInconnuSansDateDeNaissance(): void
    {
        $licencie = new Licencie(3, 'Lucas', 'Martin', 'lucas.martin@asnl.test');

        $this->assertNull($licencie->getAge());
    }

    public function testUnLicencieCorrectEstValide(): void
    {
        $licencie = new Licencie(0, 'Lucas', 'Martin', 'lucas.martin@asnl.test');
        $licencie->setTelephone('06 01 02 03 04');
        $licencie->setDateNaissance('2012-03-14');
        $licencie->setCategorie(2, 'U15');

        $this->assertSame([], $licencie->valider());
    }

    public function testValiderReprendLesReglesDeUtilisateur(): void
    {
        // Prénom vide et e-mail incorrect : ces deux règles viennent de la classe mère.
        $licencie = new Licencie(0, '', 'Martin', 'pas-un-email');
        $licencie->setCategorie(2, 'U15');

        $this->assertSame(2, count($licencie->valider()));
    }

    public function testValiderRefuseUneDateImpossibleOuFuture(): void
    {
        $licencie = new Licencie(0, 'Lucas', 'Martin', 'lucas.martin@asnl.test');
        $licencie->setCategorie(2, 'U15');

        $licencie->setDateNaissance('2012-02-31');
        $this->assertSame(['La date de naissance n\'est pas valide.'], $licencie->valider());

        $licencie->setDateNaissance('2999-01-01');
        $this->assertSame(['La date de naissance n\'est pas valide.'], $licencie->valider());
    }

    public function testValiderExigeUneCategorie(): void
    {
        $licencie = new Licencie(0, 'Lucas', 'Martin', 'lucas.martin@asnl.test');

        $this->assertSame(['Choisissez une catégorie dans la liste.'], $licencie->valider());
    }

    public function testCotisationAssociee(): void
    {
        $licencie = new Licencie(3, 'Lucas', 'Martin', 'lucas.martin@asnl.test');
        $this->assertNull($licencie->getCotisation());

        $licencie->setCotisation(new Cotisation(1, 3, 1, 120.0, Cotisation::STATUT_PAYEE));

        $this->assertTrue($licencie->getCotisation()->estPayee());
    }
}
