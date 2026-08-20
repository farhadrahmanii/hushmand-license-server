<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('company_name')->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 32)->default('active');
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 64)->unique();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('product_features', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->string('feature_key', 64);
            $table->string('name');
            $table->unique(['product_id', 'feature_key']);
        });

        Schema::create('plans', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->string('slug', 64);
            $table->string('name');
            $table->string('term', 32);
            $table->unsignedInteger('duration_days')->nullable();
            $table->unsignedInteger('max_activations')->default(1);
            $table->unsignedInteger('max_users')->nullable();
            $table->unsignedInteger('max_domains')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['product_id', 'slug']);
        });

        Schema::create('plan_features', function (Blueprint $table): void {
            $table->foreignId('plan_id')->constrained('plans')->cascadeOnDelete();
            $table->string('feature_key', 64);
            $table->primary(['plan_id', 'feature_key']);
        });

        Schema::create('licenses', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->foreignId('plan_id')->nullable()->constrained('plans')->restrictOnDelete();
            $table->string('key_prefix', 32);
            $table->char('key_hash', 64)->unique();
            $table->string('status', 32)->default('active');
            $table->string('term', 32);
            $table->dateTime('starts_at');
            $table->dateTime('expires_at')->nullable();
            $table->unsignedInteger('max_activations')->default(1);
            $table->unsignedInteger('max_users')->nullable();
            $table->unsignedInteger('max_domains')->nullable();
            $table->boolean('bind_domain')->default(false);
            $table->json('metadata')->nullable();
            $table->dateTime('suspended_at')->nullable();
            $table->dateTime('revoked_at')->nullable();
            $table->timestamps();
            $table->index(['customer_id', 'status']);
            $table->index('expires_at');
        });

        Schema::create('license_features', function (Blueprint $table): void {
            $table->foreignId('license_id')->constrained('licenses')->cascadeOnDelete();
            $table->string('feature_key', 64);
            $table->primary(['license_id', 'feature_key']);
        });

        Schema::create('installations', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('license_id')->constrained('licenses')->restrictOnDelete();
            $table->uuid('instance_id')->unique();
            $table->string('domain', 191)->nullable();
            $table->string('app_url', 191)->nullable();
            $table->string('hostname', 191)->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('app_version', 32)->nullable();
            $table->string('status', 32)->default('active');
            $table->uuid('current_token_jti')->nullable();
            $table->dateTime('activated_at');
            $table->dateTime('last_seen_at')->nullable();
            $table->dateTime('deactivated_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->unique(['license_id', 'instance_id']);
            $table->index(['license_id', 'status']);
        });

        Schema::create('license_status_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('license_id')->constrained('licenses')->restrictOnDelete();
            $table->string('from_status', 32);
            $table->string('to_status', 32);
            $table->string('reason', 191)->nullable();
            $table->unsignedBigInteger('actor_user_id')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('validation_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('license_id')->nullable()->constrained('licenses')->nullOnDelete();
            $table->foreignId('installation_id')->nullable()->constrained('installations')->nullOnDelete();
            $table->uuid('instance_id')->nullable();
            $table->uuid('request_id');
            $table->string('event_type', 32);
            $table->string('result', 32);
            $table->string('reason_code', 64)->nullable();
            $table->string('domain', 191)->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['license_id', 'created_at']);
            $table->index(['instance_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('validation_events');
        Schema::dropIfExists('license_status_events');
        Schema::dropIfExists('installations');
        Schema::dropIfExists('license_features');
        Schema::dropIfExists('licenses');
        Schema::dropIfExists('plan_features');
        Schema::dropIfExists('plans');
        Schema::dropIfExists('product_features');
        Schema::dropIfExists('products');
        Schema::dropIfExists('customers');
    }
};
