<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cartoon_recommend', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('分区名');
            $table->unsignedInteger('cartoon_id')->index()->comment('漫画id');
            $table->tinyInteger('rank')->default(0)->comment('权重');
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
        Schema::dropIfExists('cartoon_recommend');
    }
};
