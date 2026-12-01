<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('demo_requests')) {
            return;
        }
        Schema::create('demo_requests', function (Blueprint $t) {
            $t->id();
            $t->string('name', 120);
            $t->string('phone', 30);
            $t->string('business_type', 60);
            $t->text('message')->nullable();
            $t->string('ip', 45)->nullable();
            $t->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('demo_requests');
    }
};
