<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. สร้างตาราง Role (ต้องมาก่อน User)
        Schema::create('Role', function (Blueprint $table) {
            $table->integer('Role_id')->autoIncrement()->comment('หมายเลขของโรล');
            $table->string('Role_name', 10)->comment('ชื่อของโรล');
            // Primary Key กำหนดอัตโนมัติจาก autoIncrement
        });

        //  สร้างตาราง Status (ตัวปัญหา! ต้องมีตรงนี้)
        if (!Schema::hasTable('Status')) {
            Schema::create('Status', function (Blueprint $table) {
                $table->integer('Status_id')->autoIncrement()->comment('ไอดีสถานะ');
                $table->string('Status_name', 50)->comment('ชื่อสถานะ');
            });
        }
        // 2. สร้างตาราง User (ต้องมาก่อน Form)
        // Schema::create('User', function (Blueprint $table) {
        //     $table->integer('User_id')->autoIncrement()->comment('เลขไอดีของผู้ใช้');
        //     $table->string('User_name', 255)->unique()->comment('ชื่อบัญชีของผู้ใช้');
        //     $table->string('User_Email', 255)->unique()->comment('อีเมลของผู้ใช้');
        //     $table->string('User_password', 255)->comment('รหัสผ่านของผู้ใช้');

        //     $table->integer('Role_id')->comment('ไอดีของโรล');

        //     // Enum ใน Laravel
        //     $table->enum('User_status', ['0', '1'])->default('1')->comment('ใช้งาน, ไม่ใช้งาน (0, 1)');
        //     $table->enum('User_type', ['0', '1'])->comment('ผู้ใช้ภายนอก, ใน (0, 1)');

        //     $table->dateTime('User_created_at');

        //     // Foreign Key
        //     $table->foreign('Role_id')->references('Role_id')->on('Role')->onDelete('cascade');
        // });
        if (!Schema::hasTable('User')) {
            Schema::create('User', function (Blueprint $table) {
                $table->integer('User_id')->autoIncrement()->comment('ไอดีผู้ใช้');
                $table->string('User_name', 255)->unique();
                $table->string('User_Email', 255)->unique();
                $table->string('User_password', 255);
                $table->enum('User_type', ['internal', 'external'])->default('external');

                $table->integer('Role_id');    // <--- เช็คว่ามีบรรทัดนี้ไหม
                $table->integer('Status_id');  // <--- ตัวปัญหา! ต้องมีบรรทัดนี้ครับ ไม่งั้น Error

                $table->dateTime('User_created_at')->useCurrent();

                // Foreign Keys (ต้องมีคอลัมน์ข้างบนก่อน ถึงจะผูกด้านล่างได้)
                $table->foreign('Role_id')->references('Role_id')->on('Role');
                $table->foreign('Status_id')->references('Status_id')->on('Status');
            });
        }

        // 3. สร้างตาราง Form
        Schema::create('Form', function (Blueprint $table) {
            // หมายเหตุ: ใน SQL ต้นฉบับ Form_id ไม่ได้ระบุ AUTO_INCREMENT แต่ปกติควรมี ผมจึงใส่ autoIncrement ให้ครับ
            $table->integer('Form_id')->autoIncrement()->comment('ไอดีแบบประเมิน');

            $table->string('Form_name', 50)->comment('ชื่อแบบประเมิน');
            $table->integer('Form_status')->comment('สเตตัส เปิด/ปิดใช้งาน');
            $table->integer('Form_limit')->comment('จำกัดจำนวนผู้ทำ');
            $table->dateTime('Form_start_date')->comment('วันเริ่ม');
            $table->dateTime('Form_end_date')->comment('วันปิด');
            $table->dateTime('Form_create_at')->comment('วันที่สร้าง');

            $table->integer('User_id')->comment('ผู้สร้าง แบบประเมิน');
            $table->integer('Form_view_count')->comment('จำนวนผู้ทำ');
            $table->json('Form_json')->nullable();

            // Foreign Key
            $table->foreign('User_id')->references('User_id')->on('User')->onDelete('cascade');
        });

        // 4. สร้างตาราง Form_Role_Assignment (Pivot Table)
        Schema::create('Form_Role_Assignment', function (Blueprint $table) {
            $table->integer('Role_id')->comment('หมายเลขของโรล');
            $table->integer('Form_id')->comment('ไอดีของ form');

            // Composite Primary Key
            $table->primary(['Role_id', 'Form_id']);

            // Foreign Keys
            $table->foreign('Role_id')->references('Role_id')->on('Role')->onDelete('cascade');
            $table->foreign('Form_id')->references('Form_id')->on('Form')->onDelete('cascade');
        });

        // 5. สร้างตาราง Question
        Schema::create('Question', function (Blueprint $table) {
            $table->integer('Question_id')->autoIncrement()->comment('ไอดีรายละเอียด');
            $table->integer('Form_id')->comment('ไอดีแบบประเมิน');

            $table->enum('Question_type', ['text', 'radio', 'checkbox', 'dropdown'])->comment('(text/radio/checkbox/rating)');
            $table->text('Question_text')->comment('ข้อความคำถาม');
            $table->string('Question_required', 1)->default('0')->comment('0, 1 (ต้องตอบ, ไม่จำเป็นต้องตอบ)');

            // Foreign Key
            $table->foreign('Form_id')->references('Form_id')->on('Form')->onDelete('cascade');
        });

        // 6. สร้างตาราง Choice
        Schema::create('Choice', function (Blueprint $table) {
            $table->integer('Choice_id')->autoIncrement();
            $table->integer('Question_id');
            $table->text('Choice_text');
            $table->char('Value', 255);

            // Foreign Key
            $table->foreign('Question_id')->references('Question_id')->on('Question')->onDelete('cascade');
        });

        // 7. สร้างตาราง Response
        Schema::create('Response', function (Blueprint $table) {
            $table->integer('Response_id')->autoIncrement()->comment('ไอดี');
            $table->integer('User_id')->comment('ไอดีของผู้ใช้');
            $table->integer('Form_id')->comment('ไอดีของฟอร์ม');
            $table->dateTime('Time')->comment('เวลาที่ทำฟอร์ม');

            // Foreign Keys
            $table->foreign('User_id')->references('User_id')->on('User')->onDelete('cascade');
            $table->foreign('Form_id')->references('Form_id')->on('Form')->onDelete('cascade');
        });

        // 8. สร้างตาราง Answers
        Schema::create('Answers', function (Blueprint $table) {
            // หมายเหตุ: ต้นฉบับไม่มี Auto Increment แต่ผมใส่ให้เพื่อความสะดวก
            $table->integer('Answer_id')->autoIncrement()->comment('ไอดีของคำตอบ');

            $table->integer('Response_id')->comment('การทำแบบประเมิไหนใครทำ');
            $table->integer('Question_id')->comment('คำถามไหน');
            $table->text('Answer_text')->comment('คำตอบแบบพิมพ์เอง');

            // Foreign Keys
            $table->foreign('Response_id')->references('Response_id')->on('Response')->onDelete('cascade');
            $table->foreign('Question_id')->references('Question_id')->on('Question')->onDelete('cascade');
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // ลบตาราง ย้อนศร (Child -> Parent)
        Schema::dropIfExists('Answers');
        Schema::dropIfExists('Response');
        Schema::dropIfExists('Choice');
        Schema::dropIfExists('Question');
        Schema::dropIfExists('Form_Role_Assignment');
        Schema::dropIfExists('Form');
        Schema::dropIfExists('User');
        Schema::dropIfExists('Role');
    }
};
