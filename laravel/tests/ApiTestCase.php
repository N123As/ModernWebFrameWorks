<?php
namespace Tests;
use Illuminate\Foundation\Testing\RefreshDatabase;
abstract class ApiTestCase extends TestCase
{
    use RefreshDatabase;
    /**
     * @return void
     */
    protected function setUp(): void {
        parent::setUp();
        $user=new \App\Models\User();$user->name='Test admin';$user->email='admin@tests.test';$user->role='Admin';$user->password='test-password';$user->save();
        $this->withToken(app(\App\Support\Jwt::class)->issue($user->id,0));
    }
}
