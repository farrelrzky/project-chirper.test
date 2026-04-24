public function up(): void
{
    Schema::create('chirps', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')
              ->nullable()
              ->constrained()
              ->cascadeOnDelete();
        $table->string('message', 255);
        $table->timestamps();
    });
}