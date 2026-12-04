<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Adds the programmes.delete permission (Delete button on All programme
     * entries). Granted to nep_admin only; NEP Admin already holds every
     * permission via is_super_admin, the pivot row just keeps the Roles UI
     * accurate. It can be granted to other roles later through the Roles UI.
     */
    public function up(): void
    {
        $permissionId = DB::table('permissions')->where('name', 'programmes.delete')->value('id');

        if (! $permissionId) {
            $permissionId = DB::table('permissions')->insertGetId([
                'name' => 'programmes.delete',
                'display_name' => 'Delete Programmes',
                'group' => 'Programmes',
                'description' => 'Permanently delete programme entries',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $adminRoleId = DB::table('roles')->where('name', 'nep_admin')->value('id');

        if ($adminRoleId && ! DB::table('permission_role')->where('role_id', $adminRoleId)->where('permission_id', $permissionId)->exists()) {
            DB::table('permission_role')->insert([
                'role_id' => $adminRoleId,
                'permission_id' => $permissionId,
            ]);
        }
    }

    public function down(): void
    {
        $permissionId = DB::table('permissions')->where('name', 'programmes.delete')->value('id');

        if ($permissionId) {
            DB::table('permission_role')->where('permission_id', $permissionId)->delete();
            DB::table('permission_user')->where('permission_id', $permissionId)->delete();
            DB::table('permissions')->where('id', $permissionId)->delete();
        }
    }
};
