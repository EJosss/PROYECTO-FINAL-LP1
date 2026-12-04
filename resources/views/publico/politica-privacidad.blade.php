@php
    $contacto = \App\Models\ConfiguracionContacto::obtenerUnica();
@endphp

<x-layouts.publico
    title="Política de Privacidad | RE/MAX Zona"
    metaDescription="Política de Privacidad y tratamiento de datos personales de RE/MAX Zona Inmobiliaria conforme a la Ley N.º 29733 del Perú."
>
    <main id="contenido">
        <section class="page-banner" aria-labelledby="privacidad-title">
            <div class="container">
                <p class="eyebrow">Información legal</p>
                <h1 id="privacidad-title">Política de Privacidad</h1>
                <p>Tratamiento responsable de datos personales conforme a la Ley N.º 29733 (Perú).</p>
            </div>
        </section>

        <section class="section">
            <div class="container" style="max-width: 860px; display: grid; gap: 1.5rem; line-height: 1.7;">
                <article class="card info-card">
                    <h2>1. Responsable del tratamiento</h2>
                    <p>
                        <strong>{{ $contacto->nombre_empresa }}</strong>, con domicilio en
                        {{ $contacto->direccion ?: 'Puno, Perú' }}, garantiza la confidencialidad y protección de los
                        datos personales de los usuarios que se comuniquen a través de nuestros canales oficiales, en
                        cumplimiento de la Ley N.º 29733 (Ley de Protección de Datos Personales) y su Reglamento.
                    </p>
                </article>

                <article class="card info-card">
                    <h2>2. Datos recopilados y finalidad</h2>
                    <p>
                        Este sitio web público es de carácter informativo y catálogo inmobiliario. Cuando un usuario
                        decide contactarnos voluntariamente por WhatsApp, teléfono o correo electrónico, los datos
                        brindados se utilizan exclusivamente para atender consultas sobre propiedades, coordinar visitas
                        o brindar asesoría inmobiliaria.
                    </p>
                </article>

                <article class="card info-card">
                    <h2>3. Enlaces a terceros y cookies</h2>
                    <p>
                        Las fichas detalladas de cada propiedad redirigen al portal oficial de RE/MAX Perú, sujeto a sus
                        propias políticas de privacidad. Nuestro sitio utiliza únicamente cookies técnicas esenciales
                        para la seguridad y el correcto funcionamiento de la plataforma.
                    </p>
                </article>

                <article class="card info-card">
                    <h2>4. Derechos ARCO (Acceso, Rectificación, Cancelación y Oposición)</h2>
                    <p>
                        Puedes ejercer tus derechos de acceso, rectificación, cancelación u oposición respecto a tus
                        datos personales escribiendo a
                        @if($contacto->correo_contacto)
                            <a href="mailto:{{ $contacto->correo_contacto }}">{{ $contacto->correo_contacto }}</a>
                        @else
                            nuestros canales oficiales de contacto
                        @endif
                        o comunicándote al {{ $contacto->telefono_visible ?: 'teléfono oficial de la oficina' }}.
                    </p>
                </article>
            </div>
        </section>
    </main>
</x-layouts.publico>
