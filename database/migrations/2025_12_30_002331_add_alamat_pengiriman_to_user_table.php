<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('user', function (Blueprint $table) {
            $table->string('provinsi_kota')->nullable();
            $table->string('jalan')->nullable();
            $table->text('detail_alamat')->nullable();
        });
    }

    public function down()
    {
        Schema::table('user', function (Blueprint $table) {
            $table->dropColumn([
                'provinsi_kota',
                'jalan',
                'detail_alamat'
            ]);
        });
    }
};
