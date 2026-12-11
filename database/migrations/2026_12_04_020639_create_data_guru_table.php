
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_guru', function (Blueprint $table) {
            $table->id('id_guru');
            $table->string('nip')->nullable();
            $table->string('nama_guru');
            $table->unsignedBigInteger('id_mapel');
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_guru');
    }
};
