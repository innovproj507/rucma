<?php

use App\Models\CertificadoModel;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class CertificadoModelTest extends CIUnitTestCase
{
    public function testEnmascararDocumentoMuestraSoloUltimosCuatro(): void
    {
        $this->assertSame('****5678', CertificadoModel::enmascararDocumento('12345678'));
        $this->assertSame('******9012', CertificadoModel::enmascararDocumento(' 3-456-9012 '));
    }

    public function testEnmascararDocumentoCortoSeOculta(): void
    {
        $this->assertSame('***', CertificadoModel::enmascararDocumento('123'));
        $this->assertSame('', CertificadoModel::enmascararDocumento(''));
    }
}
