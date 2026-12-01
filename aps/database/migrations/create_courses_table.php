<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::create('courses', function (Blueprint $table) {
            $table->id();

            // Ownership
            $table->foreignId('tutor_id')->constrained('tutors')->cascadeOnDelete();
            $table->foreignId('co_tutor_id')->nullable()->constrained('tutors')->nullOnDelete();
            $table->foreignId('school_id')->nullable()->constrained('schools')->nullOnDelete();

            // Identity
            $table->string('name')->index();
            $table->string('slug')->unique();

            // Classification
            $table->enum('category', ['academic', 'hobby', 'special', 'language', 'sports'])->index();
            $table->string('sub_category', 100)->nullable();
            $table->enum('mode', ['online', 'offline', 'hybrid'])->index();
            $table->enum('session_type', ['group', 'personal']);
            $table->enum('difficulty', ['beginner', 'intermediate', 'advanced'])->nullable();

            // Description
            $table->string('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->json('tags')->nullable();

            // Audience
            $table->unsignedTinyInteger('age_from')->nullable();
            $table->unsignedTinyInteger('age_to')->nullable();
            $table->string('age_band', 50)->nullable();
            $table->string('class_from', 30)->nullable();
            $table->string('class_to', 30)->nullable();
            $table->string('class_band', 50)->nullable();

            // Pricing
            $table->decimal('mrp', 10, 2);
            $table->unsignedTinyInteger('discount_percent')->default(0);
            $table->decimal('final_price', 10, 2);
            $table->enum('billing_cycle', ['monthly', 'quarterly', 'half_yearly', 'yearly', 'one_time']);
            $table->decimal('registration_fee', 10, 2)->default(0);
            $table->boolean('material_included')->default(true);

            // Capacity
            $table->unsignedSmallInteger('total_seats');
            $table->unsignedSmallInteger('filled_seats')->default(0);
            $table->unsignedSmallInteger('min_seats')->nullable();

            // Schedule
            $table->string('duration_label', 50)->nullable();
            $table->unsignedTinyInteger('duration_months')->nullable();
            $table->unsignedTinyInteger('classes_per_week')->nullable();
            $table->string('session_length', 50)->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('days_of_week', 100)->nullable();
            $table->string('batch_timing', 100)->nullable();

            // Delivery
            $table->string('language', 50)->nullable();
            $table->string('platform', 100)->nullable();
            $table->boolean('is_recorded')->default(false);
            $table->string('centre_location')->nullable();
            $table->text('centre_address')->nullable();

            // Media
            $table->text('preview_video_url')->nullable();
            $table->string('thumbnail')->nullable();

            // Extras
            $table->boolean('certificate_provided')->default(false);
            $table->unsignedSmallInteger('emocoin_reward')->default(200);

            // Aggregates (denormalised counters)
            $table->decimal('avg_rating', 3, 2)->nullable();
            $table->unsignedInteger('total_reviews')->default(0);
            $table->unsignedInteger('total_enrolled')->default(0);

            // Status / flags
            $table->enum('status', ['active', 'draft', 'paused', 'completed'])->default('draft')->index();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_best_seller')->default(false);

            $table->timestamps();
        });

        // ─────────────────────────────────────────────
        // 2. course_learnings  (what-you-will-learn points)
        // ─────────────────────────────────────────────
        Schema::create('course_learnings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('point');
            $table->unsignedTinyInteger('sort_order')->default(0);
            // No timestamps needed – managed entirely through the parent course
        });

        // ─────────────────────────────────────────────
        // 3. course_batches
        // ─────────────────────────────────────────────
        Schema::create('course_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('batch_name', 100);
            $table->string('days', 100);
            $table->string('timing', 100);
            $table->unsignedSmallInteger('total_seats');
            $table->unsignedSmallInteger('filled_seats')->default(0);
            $table->date('start_date')->nullable();
            $table->enum('status', ['open', 'full', 'closed'])->default('open');
            $table->timestamps();
        });

        // ─────────────────────────────────────────────
        // 4. course_enrollments
        // ─────────────────────────────────────────────
        Schema::create('course_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->foreignId('batch_id')->nullable()->constrained('course_batches')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // Contact / guardian info
            $table->string('parent_name')->nullable();
            $table->string('phone', 20);

            // Payment
            $table->decimal('amount_paid', 10, 2);
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])->default('pending')->index();
            $table->string('payment_id', 100)->nullable();
            $table->unsignedSmallInteger('emocoin_credited')->default(0);

            // Lifecycle
            $table->timestamp('enrolled_at')->useCurrent();
            $table->enum('status', ['active', 'completed', 'cancelled'])->default('active')->index();

            $table->timestamps();
        });

        // ─────────────────────────────────────────────
        // 5. course_reviews
        // ─────────────────────────────────────────────
        Schema::create('course_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            $table->string('reviewer_name');
            $table->string('relation', 100)->nullable();
            $table->unsignedTinyInteger('rating');          // 1–5
            $table->text('review_text')->nullable();
            $table->boolean('is_approved')->default(false)->index();

            $table->timestamps();

            // Prevent duplicate reviews from the same user per course
            $table->unique(['course_id', 'user_id']);
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop in reverse dependency order
        Schema::dropIfExists('course_reviews');
        Schema::dropIfExists('course_enrollments');
        Schema::dropIfExists('course_batches');
        Schema::dropIfExists('course_learnings');
        Schema::dropIfExists('courses');
    }
};