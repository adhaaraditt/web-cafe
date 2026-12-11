<?php

namespace Tests\Unit;

use App\Support\Csv;
use PHPUnit\Framework\TestCase;

class CsvTest extends TestCase
{
    public function test_it_prefixes_formula_like_values(): void
    {
        $this->assertSame("'=SUM(A1:A2)", Csv::safe('=SUM(A1:A2)'));
        $this->assertSame("'+62 812", Csv::safe('+62 812'));
        $this->assertSame("'-1", Csv::safe('-1'));
        $this->assertSame("'@cmd", Csv::safe('@cmd'));
    }

    public function test_it_leaves_normal_values_untouched(): void
    {
        $this->assertSame('Budi Santoso', Csv::safe('Budi Santoso'));
        $this->assertSame('budi@example.com', Csv::safe('budi@example.com'));
        $this->assertSame('', Csv::safe(null));
    }
}
