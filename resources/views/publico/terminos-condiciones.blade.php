@php
    $contacto = \App\Models\ConfiguracionContacto::obtenerUnica();
@endphp

<x-layouts.publico
    title="Términos y Condiciones | RE/MAX Zona"
    metaDescription="Términos y condiciones de uso del portal inmobiliario de RE/MAX Zona Inmobiliaria."
>
    <main id="contenido">
        <section class="page-banner" aria-labelledby="terminos-title">
            <div class="container">
                <p class="eyebrow">Información legal</p>
                <h1 id="terminos-title">Términos y Condiciones</h1>
                <p>Condiciones generales de uso del portal web de {{ $contacto->nombre_empresa }}.</p>
            </div>
        </section>

        <section class="section">
            <div class="container" style="max-width: 860px; display: grid; gap: 1.5rem; line-height: 1.7;">
                <article class="card info-card">
                    <h2>1. Naturaleza del servicio</h2>
                    <p>
                        <strong>{{ $contacto->nombre_empresa }}</strong> es una oficina inmobiliaria de propiedad y
                        operación independiente perteneciente a la red RE/MAX. Este portal tiene finalidad informativa y
                        permite consultar nuestro catálogo de propiedades y acceder a sus fichas oficiales en RE/MAX Perú.
                    </p>
                </article>

                <article class="card info-card">
                    <h2>2. Información de propiedades y precios</h2>
                    <p>
                        Las fotografías, ubicaciones y precios publicados en el sitio son referenciales y están sujetos
                        a disponibilidad, verificación registral y confirmación directa con el asesor inmobiliario
                        responsable al momento de la negociación.
                    </p>
                </article>

                <article class="card info-card">
                    <h2>3. Propiedad intelectual y uso permitido</h2>
                    <p>
                        Los textos, marcas, logotipos, fotografías y diseño del portal están protegidos por la normativa
                        vigente de propiedad intelectual. Queda prohibida su reproducción, extracción automatizada o uso
                        comercial sin autorización expresa.
                    </p>
                </article>

                <article class="card info-card">
                    <h2>4. Legislación aplicable y contacto</h2>
                    <p>
                        Estos términos se rigen por las leyes de la República del Perú. Para consultas, reclamos o
                        solicitudes formales, contáctanos en
                        @if($contacto->correo_contacto)
                            <a href="mailto:{{ $contacto->correo_contacto }}">{{ $contacto->correo_contacto }}</a>
                        @else
                            nuestra sección de <a href="{{ route('contacto') }}">Contacto</a>
                        @endif.
                    </p>
                </article>
            </div>
        </section>
    </main>
</x-layouts.publico>
