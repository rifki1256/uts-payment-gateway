<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('user', function (Blueprint $table) {
            $table->string('nama_depan')->nullable();
            $table->string('nama_belakang')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('jenis_kelamin')->nullable();
        });
    }

    public function down()
    {
        Schema::table('user', function (Blueprint $table) {
            $table->dropColumn([
                'nama_depan',
                'nama_belakang',
                'tanggal_lahir',
                'jenis_kelamin'
            ]);
        });
    }
};
