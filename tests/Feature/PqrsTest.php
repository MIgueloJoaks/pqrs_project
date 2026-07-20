<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class PqrsTest extends TestCase
{
    public function test_it_stores_a_pqrs_without_user_input_for_state_or_radicado_date(): void
    {
        Artisan::call('migrate');

        $response = $this->post('/inicio', [
            'nombre_ciudadano' => 'Ana Gómez',
            'documento_de_identidad' => '123456789',
            'email' => 'ana@example.com',
            'tipo' => 'queja',
            'descripcion' => 'Problema con el servicio',
        ]);

        $response->assertRedirect('/inicio');

        $this->assertDatabaseHas('pqrs_table', [
            'nombre_ciudadano' => 'Ana Gómez',
            'documento_de_identidad' => 123456789,
            'email' => 'ana@example.com',
            'tipo' => 'queja',
            'descripcion' => 'Problema con el servicio',
            'estado' => 'pendiente',
        ]);

        $registro = DB::table('pqrs_table')->where('email', 'ana@example.com')->first();

        $this->assertNotNull($registro->fecha_de_radicado);
        $this->assertSame(now()->toDateString(), $registro->fecha_de_radicado);
    }

    public function test_it_searches_pqrs_by_document_number(): void
    {
        Artisan::call('migrate');

        DB::table('pqrs_table')->insert([
            'nombre_ciudadano' => 'Carlos Pérez',
            'documento_de_identidad' => '987654321',
            'email' => 'carlos@example.com',
            'dependencia' => 'Sin definir',
            'tipo' => 'queja',
            'descripcion' => 'Error en el sistema',
            'estado' => 'pendiente',
            'fecha_de_radicado' => now()->toDateString(),
        ]);

        $response = $this->get('/admin/buscar?documento=987654321');

        $response->assertOk();
        $response->assertSee('Carlos Pérez');
    }
}
