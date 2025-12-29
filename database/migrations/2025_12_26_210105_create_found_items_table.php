
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('found_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');        // must exist
            $table->string('category');
            $table->date('found_date');
            $table->string('location');
            $table->text('description');
            $table->string('contact_no');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('found_items');
    }
};
