@props(['screenshots' => []])

@if (count($screenshots))
    <section class="mt-16" aria-labelledby="project-screenshots-title">
        <x-ui.section-heading eyebrow="Interfaz">
            <span id="project-screenshots-title">Capturas del sistema</span>

            <x-slot:description>
                Vistas anonimizadas o construidas con datos de prueba para explicar decisiones de producto y operación.
            </x-slot:description>
        </x-ui.section-heading>

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            @foreach ($screenshots as $screenshot)
                <figure class="overflow-hidden rounded-card border border-metal-dark/30 bg-surface/80 shadow-card">
                    <img
                        src="{{ str_starts_with($screenshot['image'], 'resources/') ? Vite::asset($screenshot['image']) : $screenshot['image'] }}"
                        alt="{{ $screenshot['alt'] }}"
                        @if (! empty($screenshot['width']))
                            width="{{ $screenshot['width'] }}"
                        @endif
                        @if (! empty($screenshot['height']))
                            height="{{ $screenshot['height'] }}"
                        @endif
                        class="aspect-[16/10] w-full object-cover"
                        loading="lazy"
                        decoding="async"
                    >
                    <figcaption class="border-t border-metal-dark/30 p-6">
                        <h3 class="text-lg font-semibold text-foreground">{{ $screenshot['title'] }}</h3>
                        @if (! empty($screenshot['description']))
                            <p class="mt-2 text-sm leading-7 text-muted">{{ $screenshot['description'] }}</p>
                        @endif
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </section>
@endif
