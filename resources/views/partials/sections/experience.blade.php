<section id="experiencia" class="section-space scroll-mt-20">
    <div class="container-page">
        <x-ui.section-heading eyebrow="Trayectoria">
            De infraestructura a arquitectura de sistemas

            <x-slot:description>
                Experiencia profesional presentada desde los proyectos actuales hasta las bases técnicas que dieron origen a este recorrido.
            </x-slot:description>
        </x-ui.section-heading>

        <p class="mt-10 max-w-4xl border-l-2 border-accent pl-5 text-body">
            Mi trayectoria ha evolucionado desde soporte e infraestructura hacia desarrollo backend, arquitectura e integración de sistemas.
        </p>

        <div class="timeline mt-10">
            <x-ui.timeline-item role="Desarrollo de proyectos y soluciones independientes" company="Práctica independiente" period="2025–Actualidad">
                <p>Diseño, desarrollo y evolución de soluciones para operación clínica, gestión hospitalaria e inventarios médicos.</p>
                <ul class="mt-4 grid gap-2 text-sm text-muted sm:grid-cols-2">
                    @foreach (['Pamedic', 'CMG Hospitalización', 'CMG Almacén Clínico', 'Integración Hospitalización ↔ Almacén'] as $project)
                        <li class="flex gap-3">
                            <span class="mt-2 size-1.5 shrink-0 rounded-full bg-accent" aria-hidden="true"></span>
                            {{ $project }}
                        </li>
                    @endforeach
                </ul>
            </x-ui.timeline-item>

            <x-ui.timeline-item role="Desarrollo Backend → Arquitectura de Sistemas" company="Setenal" period="2019–2025">
                <p>Desarrollo y evolución de aplicaciones empresariales; posteriormente, arquitectura, integración, infraestructura y despliegues.</p>

                <ul class="mt-4 flex flex-wrap gap-2" aria-label="Tecnologías utilizadas en Setenal">
                    @foreach (['PHP', 'Laravel', 'Ruby on Rails', 'Python', 'Django', 'MySQL', 'PostgreSQL', 'APIs REST', 'Docker', 'Linux', 'GitLab CI/CD', 'Git', 'Kubernetes'] as $technology)
                        <li class="tech-chip">{{ $technology }}</li>
                    @endforeach
                </ul>

                <div class="mt-5 rounded-xl border border-brand-light/20 bg-canvas/40 p-4">
                    <p class="font-medium text-foreground">SIAN / Pretyre</p>
                    <p class="mt-2 text-sm leading-6 text-muted">Sistema empresarial para gestión de neumáticos utilizado en producción. También participé en automatización de despliegues mediante CI/CD para reducir intervención manual y evitar interrupciones operativas.</p>
                    <p class="mt-3 inline-flex items-center gap-2 rounded-full border border-white/10 px-3 py-1.5 text-xs font-medium text-subtle">
                        <span class="size-1.5 rounded-full bg-brand-light" aria-hidden="true"></span>
                        Software propietario · Repositorio no público
                    </p>
                </div>
            </x-ui.timeline-item>

            <x-ui.timeline-item role="Ingeniero de Soporte" company="Gobierno del Estado de Michoacán" period="2019">
                <p>Soporte técnico e infraestructura tecnológica dentro de un entorno institucional.</p>
            </x-ui.timeline-item>

            <x-ui.timeline-item role="Profesor de tiempo completo" company="Preparatoria Jaime Torres Bodet" period="2018–2019">
                <p>Informática, Geometría Analítica y Cálculo Diferencial.</p>
                <p class="mt-3 text-sm text-subtle">Esta etapa fortaleció la comunicación técnica, la estructuración de información y la explicación de conceptos complejos.</p>
            </x-ui.timeline-item>

            <x-ui.timeline-item role="Administrador TI" company="UMSNH" period="2017–2018">
                <p>Infraestructura, soporte tecnológico y desarrollo de las primeras soluciones con PHP.</p>
            </x-ui.timeline-item>
        </div>
    </div>
</section>
