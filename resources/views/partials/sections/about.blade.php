<section id="sobre-mi" class="section-space scroll-mt-20">
    <div class="container-page grid gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:items-start">
        <x-ui.section-heading eyebrow="Perfil profesional">
            Backend, arquitectura e integración de sistemas

            <x-slot:description>
                Desarrollo soluciones que deben convivir con datos, procesos y sistemas reales, desde su diseño hasta la operación en producción.
            </x-slot:description>
        </x-ui.section-heading>

        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.card class="sm:col-span-2">
                <p class="text-sm font-medium text-accent">Ingeniería en Computación</p>
                <h3 class="mt-2 text-2xl font-semibold">Desarrollador de software con enfoque en backend, arquitectura e integración de sistemas.</h3>
                <p class="mt-4 text-body">
                    Mi trayectoria comenzó en soporte e infraestructura y evolucionó hacia el desarrollo backend, el diseño de APIs, el modelado de datos, la automatización de despliegues y la arquitectura de soluciones completas.
                </p>
            </x-ui.card>

            <x-ui.card>
                <p class="text-sm font-medium text-brand-light">Sistemas en producción</p>
                <h3 class="mt-2 text-xl font-semibold">Evolución sin interrumpir la operación</h3>
                <p class="mt-4 text-body">Trabajo sobre aplicaciones existentes cuidando compatibilidad, datos registrados y procesos que ya utilizan las personas.</p>
            </x-ui.card>

            <x-ui.card>
                <p class="text-sm font-medium text-brand-light">Soluciones para salud</p>
                <h3 class="mt-2 text-xl font-semibold">Integridad, trazabilidad y confiabilidad</h3>
                <p class="mt-4 text-body">He desarrollado sistemas para gestión hospitalaria, procesos clínicos e inventarios donde la seguridad y la consistencia son parte del problema.</p>
            </x-ui.card>

            <x-ui.card class="sm:col-span-2">
                <p class="text-sm font-medium text-metal">Cómo ha evolucionado mi práctica</p>
                <ol class="mt-5 grid gap-3 sm:grid-cols-3 lg:grid-cols-5" aria-label="Evolución profesional">
                    @foreach (['Infraestructura', 'Desarrollo', 'Backend', 'Arquitectura', 'Integración'] as $stage)
                        <li class="flex items-center gap-3 rounded-xl border border-white/10 bg-canvas/40 px-4 py-3 text-sm font-medium text-muted">
                            <span class="size-2 shrink-0 rounded-full bg-accent" aria-hidden="true"></span>
                            {{ $stage }}
                        </li>
                    @endforeach
                </ol>
                <p class="mt-5 text-body">
                    Busco que cada solución pueda mantenerse, evolucionar e integrarse sin comprometer los procesos que ya existen.
                </p>
            </x-ui.card>
        </div>
    </div>
</section>
