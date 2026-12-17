<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('phone')->nullable();
            $t->string('department')->default('cs');
        });
        Schema::create('modules', function (Blueprint $t) {
            $t->id();
            $t->string('code', 20)->unique();
            $t->string('title');
            $t->string('program');
            $t->string('manager')->nullable();
            $t->unsignedTinyInteger('semester');
            $t->string('status', 20);
            $t->timestamps();
        });
        Schema::create('students', function (Blueprint $t) {
            $t->id();
            $t->string('matricule', 20)->unique();
            $t->string('name');
            $t->string('group', 5);
            $t->decimal('exam', 4, 2)->nullable();
            $t->decimal('cc', 4, 2)->nullable();
            $t->string('status', 20)->default('pending');
            $t->timestamps();
        });
        Schema::create('grade_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('student_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained();
            $t->string('action');
            $t->timestamps();
        });
        Schema::create('imports', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained();
            $t->string('module');
            $t->string('department');
            $t->string('program');
            $t->string('semester', 5);
            $t->date('exam_date');
            $t->string('file_name');
            $t->string('path');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['imports', 'grade_logs', 'students', 'modules'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['phone', 'department']));
    }
};
