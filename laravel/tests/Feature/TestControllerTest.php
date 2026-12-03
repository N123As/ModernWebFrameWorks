<?php

namespace Tests\Feature;

use Tests\TestCase;

class TestControllerTest extends TestCase
{
    /**
     * @return void
     */
    public function test_controller_returns_test_string(): void
    {
        $this->get('/test')->assertOk()->assertContent('test');
    }

    /**
     * @return void
     */
    public function test_post_is_not_allowed(): void
    {
        $this->post('/test')->assertStatus(405);
    }
}
