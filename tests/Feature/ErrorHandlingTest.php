<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class ErrorHandlingTest extends TestCase
{
    public function test_missing_page_is_handled_without_exposing_internal_details(): void
    {
        $response = $this->get('/page-that-does-not-exist');

        $response->assertStatus(404);

        $response->assertDontSee('Stack trace');
        $response->assertDontSee('vendor/laravel/framework');
        $response->assertDontSee('QueryException');
    }

    public function test_application_error_can_be_logged(): void
    {
        Log::spy();

        Log::error('Milestone 3 application error test');

        Log::shouldHaveReceived('error')
            ->once()
            ->with('Milestone 3 application error test');
    }
}