<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->foreignId('customer_role_id')->nullable()->after('customer_id')->constrained()->nullOnDelete();
            $table->boolean('notification')->default(false)->after('contact_email');
            $table->boolean('data_access')->default(false)->after('notification');
            $table->unsignedTinyInteger('onboarding_step')->default(1)->after('data_access');
            $table->boolean('is_onboarding_completed')->default(false)->after('onboarding_step');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropForeign(['customer_role_id']);
            $table->dropColumn([
                'customer_role_id',
                'notification',
                'data_access',
                'onboarding_step',
                'is_onboarding_completed'
            ]);
        });
    }
};
