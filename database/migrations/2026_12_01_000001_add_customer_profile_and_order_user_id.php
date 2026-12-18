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
        Schema::table('users', function (Blueprint $table) {
            $table->text('address')->nullable()->after('phone');
            $table->string('city', 100)->nullable()->after('address');
            $table->string('province', 100)->nullable()->after('city');
            $table->string('postal_code', 20)->nullable()->after('province');
            $table->string('bank_name', 60)->nullable()->after('postal_code');
            $table->string('bank_account_number', 50)->nullable()->after('bank_name');
            $table->string('bank_account_name', 100)->nullable()->after('bank_account_number');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            $table->string('customer_bank_name', 60)->nullable()->after('payment_method');
            $table->string('customer_bank_account', 50)->nullable()->after('customer_bank_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['customer_bank_name', 'customer_bank_account']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'address',
                'city',
                'province',
                'postal_code',
                'bank_name',
                'bank_account_number',
                'bank_account_name',
            ]);
        });
    }
};
