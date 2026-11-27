
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('articles_archives', function (Blueprint $table) {
            $table->foreignId('article_id')
                ->constrained('articles')
                ->cascadeOnDelete();

            $table->foreignId('archive_id')
                ->constrained('archives')
                ->cascadeOnDelete();

            $table->text('note')->nullable();

            $table->primary(['article_id', 'archive_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles_archives');
    }
};
