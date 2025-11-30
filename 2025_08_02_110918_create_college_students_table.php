<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('college_students', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('hall_ticket_no', 20);
            $table->string('department');
            $table->string('college');
            $table->string('graduation');
            $table->string('phone', 10);
            $table->string('email');
            $table->timestamps(); 
        });
    }

    public function down(): void {
        Schema::dropIfExists('college_students');
        
    }
};
