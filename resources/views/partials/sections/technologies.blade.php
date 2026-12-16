@php
    $technologyGroups = [
        ['title' => 'Backend', 'items' => ['PHP', 'Laravel', 'Ruby on Rails', 'Python', 'Django', 'REST APIs']],
        ['title' => 'Databases', 'items' => ['MySQL', 'PostgreSQL']],
        ['title' => 'DevOps', 'items' => ['Docker', 'Kubernetes', 'GitLab CI/CD']],
        ['title' => 'Infrastructure', 'items' => ['Linux', 'Kubernetes', 'Docker']],
        ['title' => 'Tools', 'items' => ['Git', 'GitLab CI/CD']],
    ];
@endphp

<section id="tecnologias" class="section-space scroll-mt-20">
    <div class="container-page">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <x-ui.section-heading eyebrow="Stack">
                Tecnologías

                <x-slot:description>
                    Tecnologías que respaldan el diseño, integración, despliegue y operación de las soluciones.
                </x-slot:description>
            </x-ui.section-heading>

            <p class="font-mono text-sm text-subtle">13 tecnologías · 5 áreas</p>
        </div>

        <div class="mt-12 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($technologyGroups as $group)
                <x-ui.technology-card :title="$group['title']" :technologies="$group['items']" />
            @endforeach
        </div>
    </div>
</section>
