<?php

//On utilise require_once pour importer un fichier contenant une classe 
// afin de pouvoir l’utiliser dans un autre fichier.

require_once __DIR__ . '/../src/Calcul.php'; 

use PHPUnit\Framework\TestCase;

class CalculTest extends TestCase
{
    public function testAddition()
    {
        $calcul = new Calcul();

        $resultat = $calcul->soustraction(3,3);

        $this->assertEquals(5, $resultat);
    }
}