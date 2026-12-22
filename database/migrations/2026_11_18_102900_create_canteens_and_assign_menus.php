<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('canteens', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kantin', 100)->unique();
            $table->string('lokasi')->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        $now = now();
        $defaultCanteenId = DB::table('canteens')->insertGetId([
            'nama_kantin' => 'Eko Kantin',
            'lokasi' => null,
            'deskripsi' => 'Kantin utama',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Schema::table('menus', function (Blueprint $table) {
            $table->foreignId('canteen_id')
                ->nullable()
                ->after('id')
                ->constrained('canteens')
                ->restrictOnDelete();
        });

        DB::table('menus')
            ->whereNull('canteen_id')
            ->update(['canteen_id' => $defaultCanteenId]);
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropForeign(['canteen_id']);
            $table->dropColumn('canteen_id');
        });

        Schema::dropIfExists('canteens');
    }
};
