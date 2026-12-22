<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up():void {
        Schema::create('categories',function(Blueprint $t){
            $t->id();$t->string('name');
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->timestamps();
        });

        Schema::create('brands',function(Blueprint $t){
            $t->id();$t->string('name');
            $t->string('slug')->unique();
            $t->timestamps();
        });

        Schema::create('cars',function(Blueprint $t){
            $t->id();
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->foreignId('brand_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('plate_number')->unique();
            $t->unsignedSmallInteger('year');
            $t->string('transmission');
            $t->unsignedTinyInteger('seat_capacity');
            $t->decimal('price_per_day',12,2);
            $t->decimal('driver_price_per_day',12,2)->default(0);
            $t->decimal('late_fee_per_hour',12,2)->default(0);
            $t->decimal('late_fee_per_day',12,2)->default(0);
            $t->string('status')->default('available')->index();
            $t->text('description')->nullable();
            $t->json('facilities')->nullable();
            $t->timestamps();
            $t->index(['category_id','brand_id','status']);
        });

        Schema::create('car_photos',function(Blueprint $t){
            $t->id();
            $t->foreignId('car_id')->constrained()->cascadeOnDelete();
            $t->string('path');
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('drivers',function(Blueprint $t){
            $t->id();
            $t->string('name');
            $t->string('phone');
            $t->string('license_number')->unique();
            $t->decimal('daily_rate',12,2);
            $t->string('status')->default('available');
            $t->timestamps();
        });

        Schema::create('bookings',function(Blueprint $t){
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('car_id')->constrained()->restrictOnDelete();
            $t->foreignId('driver_id')->nullable()->constrained()->nullOnDelete();
            $t->date('start_date');
            $t->date('end_date');
            $t->dateTime('pickup_at')->nullable();
            $t->dateTime('returned_at')->nullable();
            $t->string('rental_option');
            $t->unsignedInteger('days');
            $t->decimal('daily_rate',12,2);
            $t->decimal('driver_rate',12,2)->default(0);
            $t->decimal('total_price',12,2);
            $t->decimal('late_fee',12,2)->default(0);
            $t->string('status')->default('pending_payment')->index();
            $t->string('ktp_path');
            $t->string('sim_path');
            $t->string('payment_proof_path')->nullable();
            $t->string('payment_status')->default('unpaid')->index();
            $t->text('admin_notes')->nullable();
            $t->text('return_condition')->nullable();
            $t->unsignedTinyInteger('review_rating')->nullable();
            $t->text('review_text')->nullable();
            $t->timestamps();
            $t->index(['car_id','start_date','end_date']);
        });

        Schema::create('settings',function(Blueprint $t){
            $t->id();
            $t->string('key')->unique();
            $t->text('value')->nullable();
            $t->timestamps();
        });

    }

    public function down():void {
        foreach(['settings','bookings','drivers','car_photos','cars','brands','categories'] as $table)Schema::dropIfExists($table);
    }
};
