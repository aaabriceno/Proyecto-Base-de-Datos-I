<?php

use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\TestCase;

final class MockeryExampleTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    public function testMockeryCanMockAClassMethod(): void
    {
        $mock = Mockery::mock();
        $mock->shouldReceive('getValue')
             ->once()
             ->andReturn('mocked');

        $this->assertSame('mocked', $mock->getValue());
    }
}
