<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSuratsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('surats', function (Blueprint $table) {
            $table->id()->unique();
            $table->foreignId('user_id');
            $table->foreignId('divisi_id');
            $table->string('kode_surat')->unique();
            $table->integer('urutan');
            $table->string('slug');
            $table->string('title');
            $table->string('filepdf')->unique()->nullable();
            $table->string('filename')->unique()->nullable();
            // $table->string('jenis');
            $table->foreignId('jenissurat_id');
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('surats');
    }
}
