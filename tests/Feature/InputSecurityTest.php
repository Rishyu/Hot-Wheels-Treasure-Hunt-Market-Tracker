<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InputSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_car_search_is_protected_against_sql_injection(): void
    {
        $user = User::factory()->create();

        Car::factory()->create([
            'model_name' => 'Mazda 787B',
        ]);

        Car::factory()->create([
            'model_name' => 'Nissan Skyline',
        ]);

        $sqlInjection = "' OR 1=1 --";

        $response = $this->actingAs($user)
            ->get(route('cars.index', [
                'model' => $sqlInjection,
            ]));

        $response->assertOk();

        // The malicious text must not make the query return every car.
        $response->assertDontSee('Mazda 787B');
        $response->assertDontSee('Nissan Skyline');
    }

    public function test_xss_payload_is_escaped_when_car_is_displayed(): void
    {
        $user = User::factory()->create();

        $payload = '<script>alert("XSS")</script>';

        $car = Car::factory()->create([
            'model_name' => $payload,
            'series_name' => 'Security Test',
            'release_year' => 2026,
            'category' => 'TH',
            'description' => 'XSS testing car',
        ]);

        $response = $this->actingAs($user)
            ->get(route('cars.show', $car));

        $response->assertOk();

        // Raw executable JavaScript must not appear.
        $response->assertDontSee($payload, false);

        // Blade should render the value as escaped HTML.
        $response->assertSee(
            '&lt;script&gt;alert(&quot;XSS&quot;)&lt;/script&gt;',
            false
        );
    }
}