<?php
/**
 * Tests for EdEdamame
 */

use PHPUnit\Framework\TestCase;
use Ededamame\Ededamame;

class EdedamameTest extends TestCase {
    private Ededamame $instance;

    protected function setUp(): void {
        $this->instance = new Ededamame(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Ededamame::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
