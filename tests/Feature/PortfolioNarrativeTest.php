<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class PortfolioNarrativeTest extends TestCase
{
    public function test_home_tells_the_professional_story_in_the_expected_order(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder([
                'Backend, arquitectura e integración de sistemas',
                'De infraestructura a arquitectura de sistemas',
                'Soluciones que operan con procesos reales',
                'Tecnologías',
            ])
            ->assertSee('UMSNH')
            ->assertSee('Preparatoria Jaime Torres Bodet')
            ->assertSee('Gobierno del Estado de Michoacán')
            ->assertSee('Setenal')
            ->assertSee('2025–Actualidad');
    }

    public function test_home_prioritizes_only_the_three_recent_systems(): void
    {
        $response = $this->get(route('home'));

        foreach (['pamedic', 'cmg', 'cmg-almacen'] as $slug) {
            $response->assertSee('href="'.route('projects.show', $slug).'"', false);
        }

        foreach (['sian-pretyre', 'personales'] as $slug) {
            $response->assertDontSee('href="'.route('projects.show', $slug).'"', false);
        }
    }

    public function test_clinical_inventory_page_exposes_confirmed_technical_depth(): void
    {
        $this->get(route('projects.show', 'cmg-almacen'))
            ->assertOk()
            ->assertSee('435+')
            ->assertSee('2,300+')
            ->assertSee('FEFO / FIFO')
            ->assertSee('lockForUpdate')
            ->assertSee('Hospitalización ↔ Almacén')
            ->assertSee('Tokens HMAC-SHA256')
            ->assertSee('Prevención de replay');
    }

    public function test_screenshot_component_is_ready_without_rendering_an_empty_gallery(): void
    {
        $empty = Blade::render('<x-ui.project-screenshots :screenshots="[]" />');
        $this->assertSame('', trim($empty));

        $html = Blade::render(
            '<x-ui.project-screenshots :screenshots="$screenshots" />',
            ['screenshots' => [[
                'image' => '/images/example.webp',
                'alt' => 'Vista de prueba sin datos reales',
                'title' => 'Kardex unificado',
                'description' => 'Consolida movimientos en una sola vista trazable.',
                'width' => 960,
                'height' => 600,
            ]]],
        );

        $this->assertStringContainsString('Kardex unificado', $html);
        $this->assertStringContainsString('Vista de prueba sin datos reales', $html);
        $this->assertStringContainsString('loading="lazy"', $html);
        $this->assertStringContainsString('width="960"', $html);
    }
}
