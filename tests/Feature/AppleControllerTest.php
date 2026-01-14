<?php

use App\Models\Apple;
use Tests\TestCase;

class AppleControllerTest extends TestCase
{
    public function test_protected_by_basic_auth()
    {
        $response = $this->get('/admin/apple');
        $response->assertStatus(401);
        $this->assertStringContainsString('Basic realm', $response->headers->get('WWW-Authenticate'));
    }

    public function test_generate_apples()
    {
        $response = $this->withBasicAuth('admin', 'secret')->post('/admin/apple/generate', [
            'count' => 3,
        ]);
        $response->assertRedirect();
        $this->assertDatabaseCount('apples', 3);
    }
}
