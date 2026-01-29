<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // สร้างตาราง Role
        Schema::create('Role', function (Blueprint $table) {
            $table->integer('Role_id')->autoIncrement()->comment('หมายเลขของโรล');
            $table->string('Role_name', 20)->comment('ชื่อของโรล');
            $table->primary('Role_id');
        });

        // สร้างตาราง User
        Schema::create('User', function (Blueprint $table) {
            $table->integer('User_id')->autoIncrement()->comment('ไอดีผู้ใช้');
            $table->string('User_name', 255)->unique();
            $table->string('User_Email', 255)->unique();
            $table->string('User_password', 255);
            $table->enum('User_type', ['internal', 'external'])->default('external');
            $table->integer('Role_id');
            $table->enum('User_status', ['0', '1'])->default('1')->comment('ใช้งาน (1), ไม่ใช้ (0)');
            $table->boolean('is_hidden')->default(false)->comment('ซ่อนผู้ใช้ (0), ไม่ซ่อน (1)');
            $table->dateTime('User_created_at')->useCurrent();

            $table->foreign('Role_id')->references('Role_id')->on('Role');
            $table->primary('User_id');
        });

        // สร้างตาราง Form_Status (ต้องมาก่อนตาราง Form เพราะเป็น FK)
        Schema::create('Form_Status', function (Blueprint $table) {
            $table->integer('Status_id');
            $table->text('Status_name');
            $table->primary('Status_id');
        });

        // สร้างตาราง Form
        Schema::create('Form', function (Blueprint $table) {
            $table->integer('Form_id')->autoIncrement()->comment('ไอดีแบบประเมิน');
            $table->string('Form_uuid', 16)->unique()->comment('UUID 16 หลัก');
            $table->string('Form_name', 50)->comment('ชื่อแบบประเมิน');
            $table->integer('Form_status')->comment('สเตตัส เปิด/ปิดใช้งาน');
            $table->integer('Form_limit')->comment('จำกัดจำนวนผู้ทำ');
            $table->dateTime('Form_start_date')->nullable()->comment('วันเริ่ม');
            $table->dateTime('Form_end_date')->nullable()->comment('วันปิด');
            $table->dateTime('Form_create_at')->comment('วันที่สร้าง');
            $table->integer('User_id')->comment('ผู้สร้าง แบบประเมิน');
            $table->json('Form_json')->nullable()->comment('ออกแบบแบบประเมิน');
            $table->string('course', 16)->nullable()->comment('uuidของคอสระบบอบรม');

            $table->primary('Form_id');
            // $table->unique('Form_uuid');
            $table->index('Form_status');
            $table->foreign('Form_status')->references('Status_id')->on('Form_Status');
            $table->foreign('User_id')->references('User_id')->on('User')->onDelete('cascade');
        });

        // สร้างตาราง Form_Role_Assignment (pivot)
        Schema::create('Form_Role_Assignment', function (Blueprint $table) {
            $table->integer('Role_id')->comment('หมายเลขของโรล');
            $table->integer('Form_id')->comment('ไอดีของ form');
            $table->primary(['Role_id', 'Form_id']);
            $table->foreign('Role_id')->references('Role_id')->on('Role')->onDelete('cascade');
            $table->foreign('Form_id')->references('Form_id')->on('Form')->onDelete('cascade');
        });

        // สร้างตาราง Question
        // Schema::create('Question', function (Blueprint $table) {
        //     $table->integer('Question_id')->autoIncrement()->comment('ไอดีรายละเอียด');
        //     $table->integer('Form_id')->comment('ไอดีแบบประเมิน');
        //     $table->enum('Question_type', ['text', 'radio', 'checkbox', 'dropdown'])->comment('(text/radio/checkbox/rating)');
        //     $table->text('Question_text')->comment('ข้อความคำถาม');
        //     $table->string('Question_required', 1)->default('0')->comment('0, 1 (ต้องตอบ, ไม่จำเป็นต้องตอบ)');

        //     $table->primary('Question_id');
        //     $table->foreign('Form_id')->references('Form_id')->on('Form')->onDelete('cascade');
        //     $table->index('Form_id');
        // });

        // สร้างตาราง Choice
        // Schema::create('Choice', function (Blueprint $table) {
        // 	$table->integer('Choice_id')->autoIncrement();
        // 	$table->integer('Question_id');
        // 	$table->text('Choice_text');
        // 	$table->char('Value', 255);

        // 	$table->foreign('Question_id')->references('Question_id')->on('Question')->onDelete('cascade');
        // });

        // สร้างตาราง Response
        Schema::create('Response', function (Blueprint $table) {
            $table->integer('Response_id')->autoIncrement()->comment('ไอดี');
            $table->integer('User_id')->nullable()->comment('ไอดีของผู้ใช้');
            $table->string('guest_identifier', 255)->nullable();
            $table->integer('Form_id')->comment('ไอดีของฟอร์ม');
            $table->dateTime('Time')->comment('เวลาที่ทำฟอร์ม');
            $table->string('ip_address', 45)->nullable()->comment('IP ของเครื่องที่ทำฟอร์ม'); // new
            $table->char('enroll', 50)->nullable()->comment('enroll'); // new

            $table->primary('Response_id');
            $table->foreign('User_id')->references('User_id')->on('User')->onDelete('cascade');
            $table->foreign('Form_id')->references('Form_id')->on('Form')->onDelete('cascade');
            $table->index('guest_identifier');
            $table->index('Form_id');
        });

        // สร้างตาราง Answers
        Schema::create('Answers', function (Blueprint $table) {
            $table->integer('Answer_id')->autoIncrement()->comment('ไอดีของคำตอบ');
            $table->integer('Response_id')->comment('การทำแบบประเมิไหนใครทำ');
            // $table->integer('Question_id')->nullable()->comment('คำถามไหน');
            $table->text('Answer_text')->comment('คำตอบแบบพิมพ์เอง');

            $table->primary('Answer_id');
            $table->foreign('Response_id')->references('Response_id')->on('Response')->onDelete('cascade');
            // $table->foreign('Question_id')->references('Question_id')->on('Question')->onDelete('cascade');
            $table->index('Response_id');
            // $table->index('Question_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Answers');
        Schema::dropIfExists('Response');
        // Schema::dropIfExists('Choice');
        // Schema::dropIfExists('Question');
        Schema::dropIfExists('Form_Role_Assignment');
        Schema::dropIfExists('Form');
        Schema::dropIfExists('User');
        Schema::dropIfExists('Role');
        Schema::dropIfExists('Form_Status');
    }
};

