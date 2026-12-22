<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up():void {
        Schema::table('users',function(Blueprint $t){
            $t->string('role')->default('customer')->index();
            $t->string('phone')->nullable();$t->text('address')->nullable();
            $t->string('ktp_path')->nullable();$t->string('sim_path')->nullable();
            $t->timestamp('documents_verified_at')->nullable();
        });
    }

    public function down():void {
        Schema::table('users',fn(Blueprint $t)=>$t->dropColumn(['role','phone','address','ktp_path','sim_path','documents_verified_at']));
    }
};
