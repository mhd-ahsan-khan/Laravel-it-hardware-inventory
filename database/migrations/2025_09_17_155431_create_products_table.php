<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // ID
            $table->string('name'); // text
            $table->boolean('stock'); // 0|1
            $table->string('type'); // text
            // $table->text('description'); // text
            $table->text('description')->nullable()->change();            
            $table->integer('price'); // int
            $table->integer('quantity')->default(0);
            $table->timestamps(); // date created, date updated
            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
}
