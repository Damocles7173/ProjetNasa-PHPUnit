<?php

use PHPUnit\Framework\TestCase;
use App\Entities\Fusee;

class FuseeTest extends TestCase {

    public function testEtatInitial()
    {
        $fusee = new Fusee("Ariane");

        $this->assertEquals("Ariane", $fusee->getNom());

        $this->assertEmpty($fusee->getEquipage());
    }

    public function testErreurCarburant()
    {
        $this->expectException(\Exception::class);

        $fusee = new Fusee("Ariane");
        $fusee->ajouterCarburant(-10);
    }

    public function testEquipage()
    {
        $fusee = new Fusee("Ariane");
        
        $fusee->ajouterMembre("Esteban");

        $this->assertContains("Esteban", $fusee->getEquipage());
    }

    public function fournisseurPortee()
    {
        return [
                [0, 0],
                [100, 250],
                [1000, 2500]
               ];
    }

    /**
     * @dataProvider fournisseurPortee
     */
    public function testCalculPortee($litres, $attendu)
    {
        $fusee = new Fusee("Ariane");
        $this->assertEquals($attendu, $fusee->calculerPortee($litres));
    }
}