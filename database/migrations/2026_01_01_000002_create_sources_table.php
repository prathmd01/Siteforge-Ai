<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void { Schema::create('sources',function(Blueprint $t){$t->id();$t->foreignId('business_id')->constrained()->cascadeOnDelete();$t->string('kind');$t->string('label');$t->text('url')->nullable();$t->string('file_path')->nullable();$t->longText('extracted_text')->nullable();$t->json('metadata')->nullable();$t->timestamps();}); } public function down():void{Schema::dropIfExists('sources');} };
