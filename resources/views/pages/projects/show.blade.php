@extends('layouts.app', [
    'seoTitle' => "{$project['name']} | Proyectos de Felipe A. Gonzalez",
    'seoDescription' => $project['seo_description'] ?? $project['description'],
    'seoCanonical' => route('projects.show', $project['slug']),
    'seoType' => 'article',
    'seoImage' => $project['image'] ?? config('brand.assets.logotype'),
    'seoImageAlt' => $project['image_alt'] ?? config('brand.alt.logotype'),
])

@section('content')
    <article class="section-space">
        <div class="container-page">
            <a href="{{ route('home') }}#proyectos" class="text-link inline-flex items-center gap-2">
                <span aria-hidden="true">←</span>
                Volver a proyectos
            </a>

            <header class="mt-10 grid gap-10 lg:grid-cols-[1.15fr_0.85fr] lg:items-center">
                <div>
                    <p class="eyebrow">{{ $project['type'] }}</p>
                    <h1 class="heading-display mt-6 text-gradient">{{ $project['name'] }}</h1>
                    <p class="mt-7 max-w-3xl text-body text-lg">{{ $project['description'] }}</p>

                    @if (count($project['technologies']))
                        <ul class="mt-8 flex flex-wrap gap-2" aria-label="Tecnologías utilizadas">
                            @foreach ($project['technologies'] as $technology)
                                <li class="tech-chip">{{ $technology }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="aspect-[16/10] overflow-hidden rounded-card border border-metal-dark/30 bg-surface-raised shadow-card">
                    @if ($project['image'])
                        <img
                            src="{{ Vite::asset($project['image']) }}"
                            alt="{{ $project['image_alt'] ?? "Vista previa del proyecto {$project['name']}" }}"
                            width="{{ $project['image_width'] }}"
                            height="{{ $project['image_height'] }}"
                            class="h-full w-full object-cover"
                            decoding="async"
                        >
                    @else
                        <div class="flex h-full items-center justify-center bg-[radial-gradient(circle_at_center,rgb(37_99_235_/_0.2),transparent_65%)]">
                            <span class="font-mono text-sm tracking-[0.2em] text-subtle uppercase">Capturas pendientes</span>
                        </div>
                    @endif
                </div>
            </header>

            @if ($project['repository_note'] ?? null)
                <aside class="mt-8 flex items-start gap-3 rounded-xl border border-white/10 bg-surface/60 px-5 py-4 text-sm leading-6 text-muted" aria-label="Disponibilidad del código fuente">
                    <span class="mt-2 size-2 shrink-0 rounded-full bg-brand-light" aria-hidden="true"></span>
                    <p>{{ $project['repository_note'] }}</p>
                </aside>
            @endif

            @if (count($project['metrics'] ?? []))
                <dl class="mt-12 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ($project['metrics'] as $metric)
                        <div class="surface-card">
                            <dt class="text-sm leading-6 text-subtle">{{ $metric['label'] }}</dt>
                            <dd class="mt-2 font-mono text-2xl font-semibold text-accent">{{ $metric['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif

            <section class="mt-16" aria-labelledby="project-foundations-title">
                <h2 id="project-foundations-title" class="sr-only">Problema, solución y arquitectura</h2>
                <div class="grid gap-6 lg:grid-cols-3">
                    <x-ui.card>
                        <h3 class="text-sm font-medium text-accent">Problema</h3>
                        <p class="mt-4 text-body">{{ $project['problem'] }}</p>
                    </x-ui.card>

                    <x-ui.card>
                        <h3 class="text-sm font-medium text-accent">Solución</h3>
                        <p class="mt-4 text-body">{{ $project['solution'] }}</p>
                    </x-ui.card>

                    <x-ui.card>
                        <h3 class="text-sm font-medium text-accent">Arquitectura</h3>
                        <p class="mt-4 text-body">{{ $project['architecture'] }}</p>
                    </x-ui.card>
                </div>
            </section>

            @if (count($project['highlights'] ?? []))
                <section class="mt-16" aria-labelledby="technical-highlights-title">
                    <x-ui.section-heading eyebrow="Profundidad técnica">
                        <span id="technical-highlights-title">Decisiones y capacidades destacadas</span>
                    </x-ui.section-heading>

                    <div class="mt-8 grid gap-5 md:grid-cols-2">
                        @foreach ($project['highlights'] as $highlight)
                            <x-ui.card>
                                <h3 class="text-xl font-semibold text-foreground">{{ $highlight['title'] }}</h3>
                                <p class="mt-3 text-body">{{ $highlight['description'] }}</p>
                            </x-ui.card>
                        @endforeach
                    </div>
                </section>
            @endif

            <section class="mt-16 grid gap-6 lg:grid-cols-2" aria-label="Participación y resultados">
                <x-ui.card>
                    <h2 class="text-2xl font-semibold text-foreground">Responsabilidades</h2>
                    <ul class="mt-5 grid gap-3 text-body">
                        @foreach ($project['responsibilities'] as $responsibility)
                            <li class="flex gap-3">
                                <span class="mt-3 size-1.5 shrink-0 rounded-full bg-accent" aria-hidden="true"></span>
                                <span>{{ $responsibility }}</span>
                            </li>
                        @endforeach
                    </ul>
                </x-ui.card>

                <x-ui.card>
                    <h2 class="text-2xl font-semibold text-foreground">Resultados</h2>
                    <ul class="mt-5 grid gap-3 text-body">
                        @foreach ($project['results'] as $result)
                            <li class="flex gap-3">
                                <span class="mt-3 size-1.5 shrink-0 rounded-full bg-brand-light" aria-hidden="true"></span>
                                <span>{{ $result }}</span>
                            </li>
                        @endforeach
                    </ul>
                </x-ui.card>
            </section>

            @if ($project['integration'] ?? null)
                <section class="mt-16" aria-labelledby="integration-title">
                    <x-ui.section-heading eyebrow="Integración de sistemas">
                        <span id="integration-title">{{ $project['integration']['title'] }}</span>

                        <x-slot:description>{{ $project['integration']['description'] }}</x-slot:description>
                    </x-ui.section-heading>

                    <ol class="mt-8 flex flex-wrap items-center gap-2" aria-label="Flujo de integración">
                        @foreach ($project['integration']['flow'] as $step)
                            <li class="flex items-center gap-2">
                                <span class="rounded-full border border-brand-light/30 bg-surface px-4 py-2 text-sm font-medium text-metal">{{ $step }}</span>
                                @if (! $loop->last)
                                    <span class="text-accent" aria-hidden="true">→</span>
                                @endif
                            </li>
                        @endforeach
                    </ol>

                    <div class="mt-8 grid gap-5 md:grid-cols-2">
                        @foreach ($project['integration']['details'] as $detail)
                            <x-ui.card>
                                <p class="text-body">{{ $detail }}</p>
                            </x-ui.card>
                        @endforeach
                    </div>

                    <div class="mt-6 rounded-card border border-brand-light/25 bg-surface/80 p-6">
                        <h3 class="text-lg font-semibold text-foreground">Acceso delegado seguro</h3>
                        <ul class="mt-4 flex flex-wrap gap-2" aria-label="Controles de seguridad de la integración">
                            @foreach ($project['integration']['security'] as $control)
                                <li class="tech-chip">{{ $control }}</li>
                            @endforeach
                        </ul>
                    </div>
                </section>
            @endif

            <x-ui.project-screenshots :screenshots="$project['screenshots'] ?? []" />

            @if ($project['source_url'])
                <div class="mt-10">
                    <x-ui.button href="{{ $project['source_url'] }}" target="_blank" rel="noopener noreferrer">
                        Ver repositorio
                        <span aria-hidden="true">↗</span>
                        <span class="sr-only"> (se abre en una pestaña nueva)</span>
                    </x-ui.button>
                </div>
            @endif
        </div>
    </article>
@endsection
