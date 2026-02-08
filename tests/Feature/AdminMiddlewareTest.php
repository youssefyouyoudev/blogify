<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_routes_require_token(): void
    {
        config(['app.admin_token' => 'super-secret']);

        $this->get('/admin/posts')->assertForbidden();
        $this->get('/admin/posts?token=super-secret')->assertOk();
    }
}
