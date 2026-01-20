<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionsDemoSeeder extends Seeder
{
    /**
     * Create the initial roles and permissions.
     *
     * @return void
     */
    public function run()
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // create permissions
        Permission::create(['guard_name' => 'api','name' => 'register_rol']);
        Permission::create(['guard_name' => 'api','name' => 'list_rol']);
        Permission::create(['guard_name' => 'api','name' => 'edit_rol']);
        Permission::create(['guard_name' => 'api','name' => 'delete_rol']);

        Permission::create(['guard_name' => 'api','name' => 'listado_usuario']);
        Permission::create(['guard_name' => 'api','name' => 'registrar_usuario']);
        Permission::create(['guard_name' => 'api','name' => 'editar_usuario']);
        Permission::create(['guard_name' => 'api','name' => 'eliminar_usuario']);
        Permission::create(['guard_name' => 'api','name' => 'perfil_usuario']);

        Permission::create(['guard_name' => 'api','name' => 'listado_empresa']);
        Permission::create(['guard_name' => 'api','name' => 'registrar_empresa']);
        Permission::create(['guard_name' => 'api','name' => 'editar_empresa']);
        Permission::create(['guard_name' => 'api','name' => 'eliminar_empresa']);
        Permission::create(['guard_name' => 'api','name' => 'perfil_empresa']);

        Permission::create(['guard_name' => 'api','name' => 'expense_report']);
        Permission::create(['guard_name' => 'api','name' => 'invoice_report']);

        Permission::create(['guard_name' => 'api','name' => 'settings']);

        // recursos humanos
        Permission::create(['guard_name' => 'api','name' => 'incidencias']);

        Permission::create(['guard_name' => 'api','name' => 'listado_solicitudes']);
        Permission::create(['guard_name' => 'api','name' => 'registrar_permiso']);
        Permission::create(['guard_name' => 'api','name' => 'editar_permiso']);
        Permission::create(['guard_name' => 'api','name' => 'eleminar_permiso']);
        Permission::create(['guard_name' => 'api','name' => 'registrar_incapacidad']);
        Permission::create(['guard_name' => 'api','name' => 'editar_incapacidad']);
        Permission::create(['guard_name' => 'api','name' => 'eliminar_incapacidad']);

        Permission::create(['guard_name' => 'api','name' => 'listado_reclutamiento']);
        Permission::create(['guard_name' => 'api','name' => 'registrar_vacante']);
        Permission::create(['guard_name' => 'api','name' => 'editar_vacante']);
        Permission::create(['guard_name' => 'api','name' => 'eliminar_vacante']);

        Permission::create(['guard_name' => 'api','name' => 'listado_medico']);
        Permission::create(['guard_name' => 'api','name' => 'registrar_cita']);
        Permission::create(['guard_name' => 'api','name' => 'editar_cita']);
        Permission::create(['guard_name' => 'api','name' => 'eliminar_cita']);

        Permission::create(['guard_name' => 'api','name' => 'listado_visita']);
        Permission::create(['guard_name' => 'api','name' => 'registrar_visita']);
        Permission::create(['guard_name' => 'api','name' => 'editar_visita']);
        Permission::create(['guard_name' => 'api','name' => 'eliminar_visita']);

        Permission::create(['guard_name' => 'api','name' => 'listado_nomina']);
        Permission::create(['guard_name' => 'api','name' => 'registrar_nomina']);
        Permission::create(['guard_name' => 'api','name' => 'editar_nomina']);
        Permission::create(['guard_name' => 'api','name' => 'eliminar_nomina']);

        Permission::create(['guard_name' => 'api','name' => 'show_payment']);
        Permission::create(['guard_name' => 'api','name' => 'edit_payment']);

        Permission::create(['guard_name' => 'api','name' => 'activitie']);
        Permission::create(['guard_name' => 'api','name' => 'calendar']);
        // Recursos materiales y tecnologicos
        Permission::create(['guard_name' => 'api','name' => 'listado_mantenimiento']);
        Permission::create(['guard_name' => 'api','name' => 'registrar_tiket']);
        Permission::create(['guard_name' => 'api','name' => 'editar_tiket']);
        Permission::create(['guard_name' => 'api','name' => 'eliminar_tiket']);
        
        Permission::create(['guard_name' => 'api','name' => 'listado_papeleria']);
        Permission::create(['guard_name' => 'api','name' => 'insertar_papeleria']);
        Permission::create(['guard_name' => 'api','name' => 'insertar_insumos']);
        Permission::create(['guard_name' => 'api','name' => 'solicitar_papeleria']);
        Permission::create(['guard_name' => 'api','name' => 'solicitar_insumos']);

        Permission::create(['guard_name' => 'api','name' => 'listado_inventario']);
        Permission::create(['guard_name' => 'api','name' => 'registrar_inventario']);
        Permission::create(['guard_name' => 'api','name' => 'editar_inventario']);
        Permission::create(['guard_name' => 'api','name' => 'solicitar_resguardo']);
        // finanzas
        Permission::create(['guard_name' => 'api','name' => 'listado_viaticos']);
        Permission::create(['guard_name' => 'api','name' => 'registrar_viaticos']);
        Permission::create(['guard_name' => 'api','name' => 'editar_viaticos']);
        Permission::create(['guard_name' => 'api','name' => 'eliminar_viaticos']);

        Permission::create(['guard_name' => 'api','name' => 'listado_paqueteria']);
        Permission::create(['guard_name' => 'api','name' => 'registrar_paqueteria']);
        Permission::create(['guard_name' => 'api','name' => 'editar_paqueteria']);

        Permission::create(['guard_name' => 'api','name' => 'listado_vehicular']);
        Permission::create(['guard_name' => 'api','name' => 'registrar_servicio']);
        Permission::create(['guard_name' => 'api','name' => 'editar_servicio']);
        Permission::create(['guard_name' => 'api','name' => 'eliminar_servicio']);
        // servicios 
        Permission::create(['guard_name' => 'api','name' => 'listado_sala']);
        Permission::create(['guard_name' => 'api','name' => 'registrar_sala']);
        Permission::create(['guard_name' => 'api','name' => 'editar_sala']);
        Permission::create(['guard_name' => 'api','name' => 'eliminar_sala']);

        Permission::create(['guard_name' => 'api','name' => 'listado_diligencia']);
        Permission::create(['guard_name' => 'api','name' => 'registrar_diligencia']);
        Permission::create(['guard_name' => 'api','name' => 'editar_diligencia']);
        Permission::create(['guard_name' => 'api','name' => 'eliminar_diligencia']);

        Permission::create(['guard_name' => 'api','name' => 'listado_mensajeria']);
        Permission::create(['guard_name' => 'api','name' => 'registrar_mensajeria']);
        Permission::create(['guard_name' => 'api','name' => 'editar_mensajeria']);

        Permission::create(['guard_name' => 'api','name' => 'listado_diseño']);
        Permission::create(['guard_name' => 'api','name' => 'registrar_diseño']);
        Permission::create(['guard_name' => 'api','name' => 'editar_diseño']);
        // comunidad carma 
        Permission::create(['guard_name' => 'api','name' => 'listado_comunicado']);
        Permission::create(['guard_name' => 'api','name' => 'registrar_comunicado']);
        Permission::create(['guard_name' => 'api','name' => 'eliminar_comunicado']);
        Permission::create(['guard_name' => 'api','name' => 'editar_comunicado']);

        // create roles and assign existing permissions
        // $role1 = Role::create(['guard_name' => 'api','name' => 'writer']);
        // $role1->givePermissionTo('edit articles');
        // $role1->givePermissionTo('delete articles');

        // $role2 = Role::create(['guard_name' => 'api','name' => 'admin']);
        // $role2->givePermissionTo('publish articles');
        // $role2->givePermissionTo('unpublish articles');

        $role3 = Role::create(['guard_name' => 'api','name' => 'Super-Admin']);
        // gets all permissions via Gate::before rule; see AuthServiceProvider

        // create demo users
        // $user = \App\Models\User::factory()->create([
        //     'name' => 'Example User',
        //     'email' => 'test@example.com',
        //     'password' => bcrypt('12345678')
        // ]);
        // $user->assignRole($role1);

        // $user = \App\Models\User::factory()->create([
        //     'name' => 'Example Admin User',
        //     'email' => 'admin@example.com',
        //     'password' => bcrypt('12345678')
        // ]);
        // $user->assignRole($role2);

        $user = \App\Models\User::factory()->create([
            'name' => 'Super-Admin User',
            'email' => 'admin@hworkplace.mx',
            'password' => bcrypt('12345678')
        ]);
        $user->assignRole($role3);
    }
}




     