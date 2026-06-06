<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
public function up(){Schema::create('profiles',function(Blueprint $t){$t->id();$t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();$t->string('phone')->nullable();$t->text('address')->nullable();$t->text('bio')->nullable();$t->timestamps();});}
public function down(){Schema::dropIfExists('profiles');}};