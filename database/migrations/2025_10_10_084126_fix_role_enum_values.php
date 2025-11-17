<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // First, let's check what the current role values are
        $users = DB::table('users')->get();
        
        // Update any invalid role values to valid ones
        foreach ($users as $user) {
            $currentRole = $user->role;
            
            // Map any invalid roles to valid ones
            if ($currentRole === 'user') {
                DB::table('users')
                    ->where('id', $user->id)
                    ->update(['role' => 'participant']);
            }
        }

        // If the role column is an ENUM, we need to modify it
        Schema::table('users', function (Blueprint $table) {
            // Check if we need to modify the enum values
            $table->string('role', 20)->default('participant')->change();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('participant')->change();
        });
    }
};