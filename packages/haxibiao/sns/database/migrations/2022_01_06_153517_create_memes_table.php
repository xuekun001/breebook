<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMemesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('memes', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable()->comment('描述');
            $table->string('type')->default('default')->comment('类型');
            $table->integer('user_id')->comment('上传用户id');
            $table->integer('count_use')->default(0)->comment('使用次数');
            $table->integer('image_id')->comment('关联图片');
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
        Schema::dropIfExists('memes');
    }
}