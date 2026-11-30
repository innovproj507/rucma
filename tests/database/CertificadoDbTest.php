<?php

use App\Models\CertificadoModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * Pruebas con BD real (rucma_test, ver phpunit.dist.xml): consecutivos,
 * emision y verificacion publica de certificados.
 *
 * @internal
 */
final class CertificadoDbTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = true;
    protected $namespace   = 'App';
    protected $refresh     = false;

    private const TABLAS = [
        'tbl_certificados', 'tbl_curso_categoria_horas', 'tbl_cursos', 'tbl_estudiantes',
        'tbl_secuencias', 'tbl_oficina', 'tbl_categoria', 'tbl_modalidad', 'tbl_pais',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->limpiar();
        $this->db->table('tbl_pais')->insert(['idPais' => 1, 'code' => 'PA', 'nombre' => 'Panama']);
        foreach ([1 => 'PAN', 2 => 'IND'] as $id => $pref) {
            $this->db->table('tbl_oficina')->insert([
                'idOficina' => $id, 'idPais' => 1, 'code' => $pref, 'nombre' => "Oficina $id", 'prefijoCodigo' => "PAM-$pref",
            ]);
            $this->db->table('tbl_secuencias')->insert([
                'tipo' => 'certificado', 'idOficina' => $id, 'consecutivo' => 0, 'longitud' => 5,
            ]);
        }
        $this->db->table('tbl_categoria')->insert(['idCategoria' => 1, 'codigo' => 'N', 'descripcion' => 'New', 'estado' => 'A']);
        $this->db->table('tbl_modalidad')->insert(['idModalidad' => 1, 'codigo' => 'P', 'descripcion' => 'Presencial', 'estado' => 'A']);
    }

    protected function tearDown(): void
    {
        $this->limpiar();
        parent::tearDown();
    }

    private function limpiar(): void
    {
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        foreach (self::TABLAS as $t) {
            $this->db->query("TRUNCATE TABLE `$t`");
        }
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
    }

    private function estudiante(): int
    {
        $this->db->table('tbl_estudiantes')->insert(['nombre' => 'Ana', 'apellido' => 'Perez', 'dni' => '8-123-4567']);
        return (int) $this->db->insertID();
    }

    private function curso(int $idOficina = 1): int
    {
        $this->db->table('tbl_cursos')->insert([
            'idOficina' => $idOficina, 'codigo' => 'PSSR', 'nombre' => 'Seguridad', 'nombreIngles' => 'Safety', 'estado' => 'A',
        ]);
        return (int) $this->db->insertID();
    }

    private function datosEmision(int $idEstudiante, int $idCurso, int $idOficina = 1): array
    {
        return [
            'idEstudiante' => $idEstudiante, 'idOficina' => $idOficina, 'idCurso' => $idCurso,
            'idModalidad' => 1, 'idCategoria' => 1, 'idUsuarioEmisor' => null, 'horas' => 8,
            'lugarEntrega' => 'Panama', 'duracion' => 1,
            'fechaInicio' => '2026-01-01', 'fechaFinal' => '2026-01-02',
            'fechaEmision' => '2026-01-02', 'fechaExpiracion' => '2031-01-02',
        ];
    }

    public function testConsecutivoEsSecuencialYPorOficina(): void
    {
        $m = new CertificadoModel();
        $this->assertSame('AC00001', $m->siguienteConsecutivo(1));
        $this->assertSame('AC00002', $m->siguienteConsecutivo(1));
        $this->assertSame('AC00001', $m->siguienteConsecutivo(2), 'cada oficina lleva su propio contador');
    }

    public function testConsecutivoCambiaDePrefijoCada100000(): void
    {
        $this->db->table('tbl_secuencias')->where('idOficina', 1)->update(['consecutivo' => 99999]);
        $this->assertSame('AD00000', (new CertificadoModel())->siguienteConsecutivo(1));
    }

    public function testCrearGeneraCodigoYHashVerificable(): void
    {
        $m = new CertificadoModel();
        $cert = $m->crear($this->datosEmision($this->estudiante(), $this->curso()));

        $this->assertSame('PAM-PAN-PSSR-AC00001', $cert->codigo);
        $this->assertSame(10, strlen($cert->code));
        $this->assertSame(hash('sha512', $cert->codigo . $cert->code), $cert->hashcode);
    }

    public function testValidarPorCodigoAceptaEmitidoYMuestraEstudiante(): void
    {
        $m = new CertificadoModel();
        $cert = $m->crear($this->datosEmision($this->estudiante(), $this->curso()));
        $m->update($cert->idCertificado, ['estado' => 'E']);

        $valido = $m->validarPorCodigo($cert->codigo);
        $this->assertNotNull($valido);
        $this->assertSame('Ana', $valido->nombre);
    }

    public function testValidarPorCodigoRechazaCancelado(): void
    {
        $m = new CertificadoModel();
        $cert = $m->crear($this->datosEmision($this->estudiante(), $this->curso()));
        $m->update($cert->idCertificado, ['estado' => 'C']);

        $this->assertNull($m->validarPorCodigo($cert->codigo));
    }

    public function testValidarPorCodigoRechazaHashAlterado(): void
    {
        $m = new CertificadoModel();
        $cert = $m->crear($this->datosEmision($this->estudiante(), $this->curso()));
        $m->update($cert->idCertificado, ['estado' => 'E', 'code' => 'zzzzzzzzzz']);

        $this->assertNull($m->validarPorCodigo($cert->codigo));
    }

    public function testValidarPorCodigoDesconocidoDevuelveNull(): void
    {
        $this->assertNull((new CertificadoModel())->validarPorCodigo('NO-EXISTE'));
    }

    public function testCursosPorCategoriaSoloDeLaOficinaYConHoras(): void
    {
        $c1 = $this->curso(1);
        $this->curso(2);
        $sinHoras = $this->curso(1);
        $this->db->table('tbl_curso_categoria_horas')->insert(['idCurso' => $c1, 'idCategoria' => 1, 'horas' => 8]);

        $lista = (new CertificadoModel())->cursosPorCategoria(1, 1);

        $this->assertCount(1, $lista);
        $this->assertSame($c1, (int) $lista[0]->idCurso);
        $this->assertNotContains($sinHoras, array_map(fn ($r) => (int) $r->idCurso, $lista));
    }
}
