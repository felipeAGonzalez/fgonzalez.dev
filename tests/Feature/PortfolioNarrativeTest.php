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

    public function test_profile_photo_is_optional_and_uses_the_configured_public_path(): void
    {
        $photo = config('portfolio.profile.photo');

        $this->assertSame('images/profile/felipe-gonzalez.webp', $photo['path']);
        $this->assertSame('Felipe A. Gonzalez', $photo['alt']);

        $response = $this->get(route('home'))->assertOk();

        if (is_file(public_path($photo['path']))) {
            $response
                ->assertSee('data-profile-photo', false)
                ->assertSee('src="'.asset($photo['path']).'"', false)
                ->assertSee('alt="Felipe A. Gonzalez"', false);
        } else {
            $response->assertDontSee('data-profile-photo', false);
        }
    }

    public function test_experience_timeline_is_ordered_from_present_to_past(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Mi trayectoria ha evolucionado desde soporte e infraestructura hacia desarrollo backend, arquitectura e integración de sistemas.')
            ->assertSeeInOrder([
                '2025–Actualidad',
                '2019–2025',
                'Gobierno del Estado de Michoacán',
                'Preparatoria Jaime Torres Bodet',
                'UMSNH',
            ]);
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

    public function test_proprietary_project_explains_repository_availability(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Software propietario · Repositorio no público');

        $this->get(route('projects.show', 'sian-pretyre'))
            ->assertOk()
            ->assertSee('Proyecto empresarial desarrollado durante mi etapa en Setenal.')
            ->assertSee('el código fuente y el repositorio no son públicos')
            ->assertDontSee('Ver repositorio');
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
