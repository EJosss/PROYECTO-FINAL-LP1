<?php

namespace Tests\Feature;

use App\Models\Propiedad;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PreparacionProduccionTest extends TestCase
{
    use RefreshDatabase;

    public function test_robots_txt_devuelve_sitemap_con_url_absoluta(): void
    {
        $respuesta = $this->get('/robots.txt');

        $respuesta->assertOk();
        $this->assertStringContainsString('text/plain', (string) $respuesta->headers->get('Content-Type'));
        $respuesta->assertSee('Disallow: /admin/', false);
        $respuesta->assertSee('Sitemap: ' . route('sitemap'), false);
    }

    public function test_pagina_404_muestra_diseno_personalizado_remax(): void
    {
        $respuesta = $this->get('/ruta-que-no-existe-remax');

        $respuesta->assertNotFound();
        $respuesta->assertSee('No encontramos la página que buscas');
        $respuesta->assertSee('RE/MAX Zona');
    }

    public function test_layout_publico_incluye_favicon_de_marca(): void
    {
        $respuesta = $this->get(route('inicio'));

        $respuesta->assertOk();
        $respuesta->assertSee('favicon.svg', false);
        $respuesta->assertSee('apple-touch-icon.png', false);
    }

    public function test_catalogo_de_propiedades_pagina_de_12_en_12(): void
    {
        for ($i = 1; $i <= 15; $i++) {
            Propiedad::create([
                'nombre' => "Propiedad Prueba {$i}",
                'imagen' => 'images/CONTENEDOR.png',
                'ubicacion' => 'Puno Centro',
                'oficina' => Propiedad::OFICINA_PUNO,
                'precio' => 100000 + $i,
                'moneda' => Propiedad::MONEDA_DOLARES,
                'enlace_remax' => "https://www.remax.pe/propiedad/{$i}",
                'activo' => true,
                'destacada' => false,
            ]);
        }

        $pagina1 = $this->get(route('propiedades'));
        $pagina1->assertOk();
        $pagina1->assertSee('Propiedad Prueba 1');
        $pagina1->assertDontSee('Propiedad Prueba 15');
        $pagina1->assertSee('Página 1 de 2');

        $pagina2 = $this->get(route('propiedades', ['page' => 2]));
        $pagina2->assertOk();
        $pagina2->assertSee('Propiedad Prueba 15');
        $pagina2->assertSee('Página 2 de 2');
    }

    public function test_paginas_legales_responden_y_aparecen_en_el_footer(): void
    {
        $inicio = $this->get(route('inicio'));
        $inicio->assertOk();
        $inicio->assertSee(route('legal.privacidad'), false);
        $inicio->assertSee(route('legal.terminos'), false);

        $privacidad = $this->get(route('legal.privacidad'));
        $privacidad->assertOk();
        $privacidad->assertSee('Política de Privacidad');
        $privacidad->assertSee('29733');

        $terminos = $this->get(route('legal.terminos'));
        $terminos->assertOk();
        $terminos->assertSee('Términos y Condiciones');
    }

    public function test_footer_incluye_acceso_personal_y_seeder_no_recrea_admin_inicial(): void
    {
        $inicio = $this->get(route('inicio'));
        $inicio->assertOk();
        $inicio->assertSee('Acceso personal');
        $inicio->assertSee(route('login'), false);

        \App\Models\Usuario::create([
            'nombre' => 'Gerencia Real',
            'correo' => 'gerencia@remaxzona.com',
            'password' => 'ClaveSuperSegura2026!',
            'rol' => \App\Models\Usuario::ROL_ADMINISTRADOR,
            'activo' => true,
        ]);

        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $this->assertDatabaseHas('usuarios', ['correo' => 'gerencia@remaxzona.com']);
        $this->assertDatabaseMissing('usuarios', ['correo' => 'admin@remaxzona.com']);
        $this->assertDatabaseMissing('usuarios', ['correo' => 'marketing@remaxzona.com']);
    }
}
