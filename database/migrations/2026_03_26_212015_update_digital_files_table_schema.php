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
        Schema::table('digital_files', function (Blueprint $table) {
            $table->string('location')->nullable()->after('category_id');
            $table->date('document_date')->nullable()->after('location');
            $table->string('tags')->nullable()->after('document_date');
            
            if (Schema::hasColumn('digital_files', 'category')) {
                $table->dropColumn('category');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('digital_files', function (Blueprint $table) {
            $table->string('category')->after('size')->nullable();
            $table->dropColumn(['location', 'document_date', 'tags']);
        });
    }
};
