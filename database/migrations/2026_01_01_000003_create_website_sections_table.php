<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void { Schema::create('website_sections',function(Blueprint $t){$t->id();$t->foreignId('business_id')->constrained()->cascadeOnDelete();$t->string('type');$t->string('title');$t->json('content');$t->unsignedInteger('position')->default(0);$t->boolean('visible')->default(true);$t->timestamps();}); } public function down():void{Schema::dropIfExists('website_sections');} };
