<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MakeBlogPostColumnsNullable extends Migration
{
    public function up()
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->unsignedBigInteger('media_id')->nullable()->change();
            //$table->timestamp('published_at')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->unsignedBigInteger('media_id')->nullable(false)->change();
//$table->timestamp('published_at')->nullable(false)->change();
        });
    }
}