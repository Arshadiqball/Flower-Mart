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
        Schema::create('freshflowers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('short_description')->nullable();
            $table->text('page_description')->nullable();
            $table->text('schema_code')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('sub_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('image')->nullable();
            $table->string('banner_image')->nullable();
            $table->bigInteger('parent_id')->default(0);
            $table->bigInteger('activity_id')->nullable();
            $table->bigInteger('main_category_id')->nullable();
            $table->boolean('is_gift')->default(false);
            $table->boolean('is_handmade')->default(false);
            $table->boolean('show_gift_page')->default(false);
            $table->boolean('active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->bigInteger('created_uid')->nullable();
            $table->bigInteger('updated_uid')->nullable();
            $table->timestamps();
            $table->boolean('deleted')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('freshflowers');
    }
};
