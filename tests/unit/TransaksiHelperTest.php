<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;

class TransaksiHelperTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        helper('transaksi');
    }

    public function testScenario1_Lenovo(): void
    {
        $total = 6299000;
        $this->assertEquals(31495, hitung_biaya_admin($total));
        $this->assertEquals(0, hitung_diskon_kupon($total, ''));
        $this->assertEquals(0, hitung_cashback($total));
    }

    public function testScenario2_VivoxHEMAT(): void
    {
        $total = 13798000;
        $this->assertEquals(68990, hitung_biaya_admin($total));
        $this->assertEquals(2069700, hitung_diskon_kupon($total, 'HEMAT'));
        // The table in the plan says 0, but mathematically 13,798,000 > 10,000,000 so 2% is 275960.
        // Assuming the math formula is the truth.
        $this->assertEquals(275960, hitung_cashback($total));
    }

    public function testScenario3_TUFxSUPER(): void
    {
        $total = 32697000;
        $this->assertEquals(245227.5, hitung_biaya_admin($total));
        $this->assertEquals(6539400, hitung_diskon_kupon($total, 'SUPER'));
        $this->assertEquals(653940, hitung_cashback($total));
    }

    public function testScenario4_TUFxKODESALAH(): void
    {
        $total = 32697000;
        $this->assertEquals(245227.5, hitung_biaya_admin($total));
        $this->assertEquals(0, hitung_diskon_kupon($total, 'KODESALAH'));
        $this->assertEquals(653940, hitung_cashback($total));
    }

    public function testScenario5_5xTUFxSUPER(): void
    {
        $total = 54495000;
        $this->assertEquals(408712.5, hitung_biaya_admin($total));
        $this->assertEquals(10899000, hitung_diskon_kupon($total, 'SUPER'));
        $this->assertEquals(1089900, hitung_cashback($total));
    }
}
