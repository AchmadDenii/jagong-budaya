
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('archives_media', function (Blueprint $table) {
            $table->foreignId('archive_id')
                ->constrained('archives')
                ->cascadeOnDelete();

            $table->foreignId('media_id')
                ->constrained('media')
                ->restrictOnDelete();

            $table->enum('role', ['cover', 'file'])
                ->default('file');

            $table->unsignedInteger('sort_order')->default(0);
            $table->text('caption')->nullable();

            $table->primary(['archive_id', 'media_id']);
            $table->index(['archive_id', 'role']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('archives_media');
    }
};
