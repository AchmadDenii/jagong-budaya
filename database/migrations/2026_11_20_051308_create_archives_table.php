
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('archives', function (Blueprint $table) {
            $table->id();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('title');
            $table->string('slug')->unique();

            $table->enum('archive_type', [
                'photo',
                'document',
                'map',
                'newspaper',
                'letter',
                'other',
            ]);

            $table->longText('description')->nullable();
            $table->string('creator')->nullable();
            $table->string('source')->nullable();
            $table->date('archive_date')->nullable();

            $table->enum('date_precision', [
                'exact',
                'year',
                'estimated',
                'unknown',
            ])->default('unknown');

            $table->string('date_note')->nullable();
            $table->text('rights_statement')->nullable();

            $table->enum('status', ['draft', 'published'])
                ->default('draft');

            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['archive_type', 'status']);
            $table->index(['status', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('archives');
    }
};
