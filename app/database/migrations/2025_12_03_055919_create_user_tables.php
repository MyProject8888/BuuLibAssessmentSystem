<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. ตาราง Role (เช่น Admin, User)
        Schema::create('Role', function (Blueprint $table) {
            $table->integer('Role_id')->autoIncrement()->comment('ไอดีของโรล');
            $table->string('Role_name', 50)->comment('ชื่อบทบาท');
        });

        // 2. ตาราง Status (เก็บสถานะ: เปิดใช้งาน, ปิดใช้งาน)
        Schema::create('Status', function (Blueprint $table) {
            $table->integer('Status_id')->autoIncrement()->comment('ไอดีสถานะ');
            $table->string('Status_name', 50)->comment('ชื่อสถานะ (เช่น Active, Inactive)');
        });

        // 3. ตาราง User
        Schema::create('User', function (Blueprint $table) {
            $table->integer('User_id')->autoIncrement()->comment('ไอดีผู้ใช้');
            $table->string('User_name', 255)->unique();
            $table->string('User_Email', 255)->unique();
            $table->string('User_password', 255);

            // เก็บค่าเป็น 'internal' หรือ 'external' (ตั้งค่าเริ่มต้นเป็น external)
            $table->enum('User_type', ['internal', 'external'])
                ->default('external')
                ->comment('ประเภทผู้ใช้: internal=ภายใน, external=ภายนอก');
            // -------------------

            // Foreign Keys
            $table->integer('Role_id')->comment('ผูกกับตาราง Role');
            $table->integer('Status_id')->comment('ผูกกับตาราง Status');

            $table->dateTime('User_created_at')->useCurrent();

            // เชื่อมความสัมพันธ์
            $table->foreign('Role_id')->references('Role_id')->on('Role');
            $table->foreign('Status_id')->references('Status_id')->on('Status');
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_tables');
    }
};
