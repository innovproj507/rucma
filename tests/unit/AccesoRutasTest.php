<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * Deny-by-default: las rutas privadas redirigen a login sin sesion.
 *
 * @internal
 */
final class AccesoRutasTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    /**
     * @dataProvider rutasPrivadas
     */
    public function testRutaPrivadaRedirigeALogin(string $metodo, string $ruta): void
    {
        $result = $this->withSession([])->call($metodo, $ruta);
        $this->assertTrue($result->isRedirect(), "$metodo $ruta debe redirigir");
        $this->assertStringContainsString('login', $result->getRedirectUrl());
    }

    public static function rutasPrivadas(): array
    {
        return [
            ['get', 'dashboard'],
            ['get', 'usuarios'],
            ['get', 'certificados/1/ver'],
            ['get', 'reportes/exportar'],
        ];
    }

    public function testLoginEsPublico(): void
    {
        $this->withSession([])->get('login')->assertOK();
    }
}
