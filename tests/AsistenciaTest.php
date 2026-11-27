<?php
use PHPUnit\Framework\TestCase;

class AsistenciaTest extends TestCase {
    public function testLimiteFaltasNoSuperado() {
        $faltas = 14; $limite = 15;
        $this->assertFalse(($faltas + 1) > $limite);
    }
    public function testLimiteFaltasSuperado() {
        $faltas = 15; $limite = 15;
        $this->assertTrue(($faltas + 1) > $limite);
    }
    public function testEstadoValido() {
        $validos = ['Presente','Tarde','Falta','Justificado'];
        $this->assertContains('Tarde', $validos);
        $this->assertNotContains('Ausente', $validos);
    }
    public function testDniFormato() {
        $dni = '30123456';
        $this->assertMatchesRegularExpression('/^\d{7,8}$/', $dni);
    }
}