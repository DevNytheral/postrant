<?php

namespace Tests\Feature;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private Rol $adminRol;
    private Rol $meseroRol;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminRol = Rol::create([
            'nombre_rol' => 'Administrador',
            'descripcion' => 'Admin test',
        ]);

        $this->meseroRol = Rol::create([
            'nombre_rol' => 'Mesero',
            'descripcion' => 'Mesero test',
        ]);
    }

    public function test_login_exitoso_con_usuario_activo(): void
    {
        $usuario = Usuario::create([
            'nombres' => 'Admin',
            'apellidos' => 'Sistema',
            'num_identificacion' => '12345678',
            'correo' => 'admin@postrant.com',
            'nombre_usuario' => 'admin',
            'password' => 'secret123',
            'estado' => 'activo',
            'fecha_ingreso' => '2026-01-01',
            'id_rol' => $this->adminRol->id,
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'login' => 'admin',
            'password' => 'secret123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'access_token',
                    'token_type',
                    'expires_in',
                    'usuario' => [
                        'id',
                        'nombres',
                        'apellidos',
                        'nombre_usuario',
                        'correo',
                        'estado',
                        'rol',
                        'permisos',
                    ],
                ],
            ]);

        $this->assertEquals('Administrador', $response->json('data.usuario.rol'));
        $this->assertTrue(in_array('usuarios.create', $response->json('data.usuario.permisos')));
    }

    public function test_login_falla_con_credenciales_invalidas(): void
    {
        Usuario::create([
            'nombres' => 'Mesero',
            'apellidos' => 'Prueba',
            'num_identificacion' => '87654321',
            'correo' => 'mesero@postrant.com',
            'nombre_usuario' => 'mesero',
            'password' => 'correct_pass',
            'estado' => 'activo',
            'fecha_ingreso' => '2026-01-01',
            'id_rol' => $this->meseroRol->id,
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'login' => 'mesero',
            'password' => 'wrong_pass',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'status' => 401,
                'message' => 'Usuario o contraseña incorrectos.',
            ]);
    }

    public function test_login_falla_con_cuenta_inactiva(): void
    {
        Usuario::create([
            'nombres' => 'Inactivo',
            'apellidos' => 'User',
            'num_identificacion' => '99999999',
            'correo' => 'inactivo@postrant.com',
            'nombre_usuario' => 'inactivo',
            'password' => 'pass123',
            'estado' => 'inactivo',
            'fecha_ingreso' => '2026-01-01',
            'id_rol' => $this->meseroRol->id,
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'login' => 'inactivo',
            'password' => 'pass123',
        ]);

        $response->assertStatus(403)
            ->assertJson([
                'status' => 403,
                'message' => 'Cuenta deshabilitada, contacte al administrador.',
            ]);
    }

    public function test_perfil_me_y_logout(): void
    {
        $usuario = Usuario::create([
            'nombres' => 'Juan',
            'apellidos' => 'Perez',
            'num_identificacion' => '11223344',
            'correo' => 'juan@postrant.com',
            'nombre_usuario' => 'juanp',
            'password' => 'password',
            'estado' => 'activo',
            'fecha_ingreso' => '2026-01-01',
            'id_rol' => $this->meseroRol->id,
        ]);

        $token = auth('api')->login($usuario);

        // Consultar /me
        $meResponse = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/auth/me');

        $meResponse->assertStatus(200)
            ->assertJsonPath('data.rol', 'Mesero')
            ->assertJsonPath('data.usuario.nombre_usuario', 'juanp');

        // Logout
        $logoutResponse = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/v1/auth/logout');

        $logoutResponse->assertStatus(200)
            ->assertJsonPath('message', 'Sesión cerrada correctamente.');
    }

    public function test_verificacion_de_roles_y_permisos_en_modelo(): void
    {
        $admin = Usuario::create([
            'nombres' => 'Admin',
            'apellidos' => 'Total',
            'num_identificacion' => '10101010',
            'correo' => 'admin_total@postrant.com',
            'nombre_usuario' => 'admin_total',
            'password' => 'password',
            'estado' => 'activo',
            'fecha_ingreso' => '2026-01-01',
            'id_rol' => $this->adminRol->id,
        ]);

        $mesero = Usuario::create([
            'nombres' => 'Mesero',
            'apellidos' => 'Salon',
            'num_identificacion' => '20202020',
            'correo' => 'mesero_salon@postrant.com',
            'nombre_usuario' => 'mesero_salon',
            'password' => 'password',
            'estado' => 'activo',
            'fecha_ingreso' => '2026-01-01',
            'id_rol' => $this->meseroRol->id,
        ]);

        // Administrador tiene rol y comodín de permisos
        $this->assertTrue($admin->hasRole('Administrador'));
        $this->assertFalse($admin->hasRole('Mesero'));
        $this->assertTrue($admin->hasPermission('usuarios.create'));
        $this->assertTrue($admin->hasPermission('cualquier.permiso.inexistente'));

        // Mesero tiene rol Mesero y solo sus permisos definidos
        $this->assertTrue($mesero->hasRole('Mesero'));
        $this->assertFalse($mesero->hasRole('Administrador'));
        $this->assertTrue($mesero->hasPermission('pedidos.create'));
        $this->assertTrue($mesero->hasPermission('mesas.read'));
        $this->assertFalse($mesero->hasPermission('usuarios.create'));
        $this->assertFalse($mesero->hasPermission('compras.create'));
    }
}
