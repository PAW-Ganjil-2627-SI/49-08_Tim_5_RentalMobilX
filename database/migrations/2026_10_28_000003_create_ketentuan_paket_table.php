<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('ketentuan_paket',function(Blueprint $table){$table->increments('id_ketentuan');$table->unsignedInteger('id_paket');$table->string('isi_ketentuan',255);$table->unsignedInteger('urutan')->default(1);$table->foreign('id_paket')->references('id_paket')->on('paket_sewa')->cascadeOnDelete();}); } public function down(): void { Schema::dropIfExists('ketentuan_paket'); } };
