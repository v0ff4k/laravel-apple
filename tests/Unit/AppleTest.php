<?php

use App\Models\Apple;
use Tests\TestCase;

class AppleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate:fresh');
    }

    public function test_cannot_eat_while_on_tree()
    {
        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('Съесть нельзя, яблоко на дереве');

        $apple = Apple::createRandom();
        $apple->eat(10);
    }

    public function test_fall_and_eat()
    {
        $apple = Apple::createRandom();
        $apple->fallToGround();
        $this->assertEquals(Apple::STATUS_ON_GROUND, $apple->status);

        $apple->eat(30);
        $this->assertEquals(30.0, $apple->eaten_percent);
    }

    public function test_fully_eaten_deletes()
    {
        $apple = Apple::createRandom();
        $apple->fallToGround();
        $apple->eat(100);

        $this->assertDatabaseMissing('apples', ['id' => $apple->id]);
    }

    public function test_rotten_after_five_hours()
    {
        $apple = Apple::createRandom();
        $apple->update(['fell_at_timestamp' => time() - 6 * 3600]);

        $this->assertEquals(Apple::STATUS_ROTTEN, $apple->freshInstance()->status);
    }
}
