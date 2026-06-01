<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('modules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->unique(['course_id', 'name']);
            $table->index(['course_id', 'sort_order']);
        });

        Schema::create('course_sets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('course_id')->constrained()->restrictOnDelete();
            $table->string('code', 20);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('status', 20)->default('planned')->index();
            $table->timestamps();

            $table->unique(['course_id', 'code']);
            $table->index(['course_id', 'status']);
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('enrollment_number');
            $table->string('service_number', 50)->unique()->index();

            // Military/Service Information
            $table->string('arm_of_service');
            $table->string('rank');

            // Personal Information
            $table->string('firstname');
            $table->string('middlename')->nullable();
            $table->string('surname');
            $table->string('sex');
            $table->string('date_of_birth');

            // Personal Details
            $table->string('blood_group');
            $table->string('religion');
            $table->string('state');
            $table->string('lga');
            $table->string('email')->index();
            $table->string('phone_number');
            $table->string('qualifications');
            $table->string('corp');
            $table->string('formation');
            $table->string('date_of_ec');
            $table->text('address');

            // Next of Kin
            $table->string('nok_name');
            $table->string('nok_phone_number');
            $table->string('nok_relationship');
            $table->text('nok_address');

            // Passport
            $table->string('passport')->nullable();

            $table->timestamps();
        });

        Schema::create('enrollments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_set_id')->constrained()->cascadeOnDelete();
            $table->string('enrollment_number', 80)->nullable();
            $table->string('status', 20)->default('active')->index();
            $table->timestamp('enrolled_at')->nullable()->index();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['student_id', 'course_set_id']);
            $table->unique(['course_set_id', 'enrollment_number']);
            $table->index(['course_set_id', 'status']);
        });

        Schema::create('results', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_set_id')->constrained()->cascadeOnDelete();
            $table->decimal('total_score', 8, 2)->default(0);
            $table->decimal('average_score', 5, 2)->default(0);
            $table->string('grade', 5)->nullable()->index();
            $table->string('remark', 50)->nullable()->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['student_id', 'course_set_id']);
            $table->index(['course_set_id', 'average_score']);
        });

        Schema::create('result_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('result_id')->constrained()->cascadeOnDelete();
            $table->foreignId('module_id')->constrained()->restrictOnDelete();
            $table->decimal('score', 5, 2)->default(0);
            $table->string('grade', 5)->nullable();
            $table->string('remark', 50)->nullable();
            $table->timestamps();

            $table->unique(['result_id', 'module_id']);
            $table->index(['module_id', 'score']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('result_items');
        Schema::dropIfExists('results');
        Schema::dropIfExists('enrollments');
        Schema::dropIfExists('students');
        Schema::dropIfExists('course_sets');
        Schema::dropIfExists('modules');
        Schema::dropIfExists('courses');
    }
};
