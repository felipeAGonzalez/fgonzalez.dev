@php
    $projects = collect(config('portfolio.projects', []))->where('featured', true);
@endphp

<section id="proyectos" class="section-space scroll-mt-20">
    <div class="container-page">
        <x-ui.section-heading eyebrow="Sistemas seleccionados">
            Soluciones que operan con procesos reales

            <x-slot:description>
                Tres proyectos recientes donde backend, integridad de datos, evolución segura e integración entre sistemas son parte central de la solución.
            </x-slot:description>
        </x-ui.section-heading>

        <div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($projects as $project)
                <x-ui.project-card
                    :name="$project['name']"
                    :description="$project['description']"
                    :technologies="$project['technologies']"
                    :image="$project['image'] ? Vite::asset($project['image']) : null"
                    :image-alt="$project['image_alt']"
                    :image-width="$project['image_width']"
                    :image-height="$project['image_height']"
                    :type="$project['type']"
                    :href="route('projects.show', $project['slug'])"
                />
            @endforeach
        </div>
    </div>
</section>
