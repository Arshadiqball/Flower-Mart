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
        Schema::create('ocasions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('image');
            $table->string('banner_image')->nullable();
            $table->text('short_description')->nullable();
            $table->text('page_description')->nullable();
            $table->text('schema_code')->nullable();
            $table->smallInteger('active')->default(1);
            $table->integer('parent_id')->default(0);
            $table->integer('activity_id')->nullable();
            $table->integer('main_category_id')->nullable();
            $table->smallInteger('is_gift')->default(0);
            $table->smallInteger('is_handmade')->default(0);
            $table->smallInteger('show_gift_page')->default(0);
            $table->smallInteger('deleted')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->bigInteger('created_uid')->nullable();
            $table->bigInteger('updated_uid')->nullable();
            $table->string('sub_title')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ocasions');
    }
};
