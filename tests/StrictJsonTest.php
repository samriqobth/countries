<?php

namespace PragmaRX\Countries\Tests\Service;

use Exception;
use PHPUnit\Framework\TestCase;
use PragmaRX\Countries\Package\Services\Helper;

class StrictJsonTest extends TestCase
{
    public function testStrictJsonIsLoaded(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'countries-json-');
        try {
            file_put_contents($file, '{"name":"Yemen","code":"YE","active":true}');
            $data = (new Helper(null))->loadJson($file);
            $this->assertSame('Yemen', $data->get('name'));
            $this->assertSame('YE', $data->get('code'));
            $this->assertTrue($data->get('active'));
        } finally {
            unlink($file);
        }
    }

    public function testNonStandardJsonIsRejected(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'countries-json-');
        try {
            file_put_contents($file, "{name: 'Yemen',}");
            $this->expectException(Exception::class);
            $this->expectExceptionMessage('Error decoding json file:');
            (new Helper(null))->loadJson($file);
        } finally {
            unlink($file);
        }
    }
}
