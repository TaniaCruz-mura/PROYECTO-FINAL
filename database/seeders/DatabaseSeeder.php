<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        // ===== USUARIOS SEMILLA =====
        $admin = User::firstOrCreate(['email' => 'admin@gestorpro.test'], [
            'name'     => 'Admin General',
            'password' => Hash::make('password'),
        ]);
        $admin->syncRoles(['admin']);

        $lider = User::firstOrCreate(['email' => 'lider@gestorpro.test'], [
            'name'     => 'Lider Demo',
            'password' => Hash::make('password'),
        ]);
        $lider->syncRoles(['lider']);

        $colaborador = User::firstOrCreate(['email' => 'colaborador@gestorpro.test'], [
            'name'     => 'Colaborador Demo',
            'password' => Hash::make('password'),
        ]);
        $colaborador->syncRoles(['colaborador']);

        $invitado = User::firstOrCreate(['email' => 'invitado@gestorpro.test'], [
            'name'     => 'Invitado Demo',
            'password' => Hash::make('password'),
        ]);
        $invitado->syncRoles(['invitado']);

        // ===== PROYECTOS EN ESPAÑOL =====
        $proyectos = [
            [
                'name'        => 'Rediseño Web Institucional',
                'description' => 'Modernizar el sitio web de la institución con nueva identidad visual y mejor experiencia de usuario.',
                'status'      => 'activo',
            ],
            [
                'name'        => 'Sistema de Gestión de Inventario',
                'description' => 'Desarrollar un sistema para controlar el stock de productos y materiales de la empresa.',
                'status'      => 'activo',
            ],
            [
                'name'        => 'Aplicación Móvil de Ventas',
                'description' => 'Crear una aplicación móvil para que los vendedores registren pedidos en tiempo real.',
                'status'      => 'pausado',
            ],
            [
                'name'        => 'Portal de Atención al Cliente',
                'description' => 'Implementar un portal web donde los clientes puedan consultar sus solicitudes y facturas.',
                'status'      => 'activo',
            ],
            [
                'name'        => 'Migración a la Nube',
                'description' => 'Migrar los servidores locales a infraestructura en la nube para mejorar la disponibilidad.',
                'status'      => 'finalizado',
            ],
        ];

        foreach ($proyectos as $datos) {
            $proyecto = Project::create([
                ...$datos,
                'owner_id' => $lider->id,
            ]);

            // Agregar miembros al proyecto
            $proyecto->members()->syncWithoutDetaching([
                $lider->id        => ['project_role' => 'lider'],
                $colaborador->id  => ['project_role' => 'colaborador'],
                $invitado->id     => ['project_role' => 'invitado'],
            ]);

            // Tareas en español para cada proyecto
            $tareas = [
                ['titulo' => 'Análisis de requisitos', 'estado' => 'completada', 'prioridad' => 'alta'],
                ['titulo' => 'Diseño de base de datos', 'estado' => 'completada', 'prioridad' => 'alta'],
                ['titulo' => 'Desarrollo del módulo principal', 'estado' => 'en_progreso', 'prioridad' => 'alta'],
                ['titulo' => 'Implementar autenticación de usuarios', 'estado' => 'en_progreso', 'prioridad' => 'media'],
                ['titulo' => 'Diseño de interfaz de usuario', 'estado' => 'pendiente', 'prioridad' => 'media'],
                ['titulo' => 'Pruebas unitarias', 'estado' => 'pendiente', 'prioridad' => 'media'],
                ['titulo' => 'Documentación técnica', 'estado' => 'pendiente', 'prioridad' => 'baja'],
                ['titulo' => 'Despliegue en servidor de producción', 'estado' => 'pendiente', 'prioridad' => 'alta'],
            ];

            foreach ($tareas as $t) {
                $tarea = $proyecto->tasks()->create([
                    'title'       => $t['titulo'],
                    'description' => 'Descripción detallada de la tarea: ' . $t['titulo'],
                    'status'      => $t['estado'],
                    'priority'    => $t['prioridad'],
                    'due_date'    => now()->addDays(rand(5, 60)),
                    'assignee_id' => $colaborador->id,
                ]);

                // Comentarios en español
                $comentarios = [
                    'Revisado y aprobado por el equipo.',
                    'Se necesita más información para continuar.',
                    'En proceso, avance del 60%.',
                    'Pendiente de revisión del líder.',
                ];
                foreach (array_slice($comentarios, 0, 2) as $cuerpo) {
                    $tarea->comments()->create([
                        'user_id' => $colaborador->id,
                        'body'    => $cuerpo,
                    ]);
                }
            }
        }
    }
}
