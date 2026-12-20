<?php
/**
 * Tests for coneforge
 */

use PHPUnit\Framework\TestCase;
use Coneforge\Coneforge;

class ConeforgeTest extends TestCase {
    private Coneforge $instance;

    protected function setUp(): void {
        $this->instance = new Coneforge(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Coneforge::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
