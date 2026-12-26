<?php
/**
 * Tests for HeadHalwa
 */

use PHPUnit\Framework\TestCase;
use Headhalwa\Headhalwa;

class HeadhalwaTest extends TestCase {
    private Headhalwa $instance;

    protected function setUp(): void {
        $this->instance = new Headhalwa(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Headhalwa::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
