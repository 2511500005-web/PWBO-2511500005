<?php

return new class {
    public function up()
    {
        Schema::create('penerbit', function ($table) {
            $table->id();
            $table->string('nama', 100);
            $table->text('alamat')->nullable();
            $table->timestamps();
        });

        Schema::create('pengarang', function ($table) {
            $table->id();
            $table->string('nama', 100);
            $table->text('alamat')->nullable();
            $table->timestamps();
        });

        Schema::create('buku', function ($table) {
            $table->id();
            $table->foreignId('penerbit_id')->constrained('penerbit')->restrictOnDelete();
            $table->foreignId('pengarang_id')->constrained('pengarang')->restrictOnDelete();
            $table->string('judul', 200);
            $table->string('kategori', 50);
            $table->year('tahun_terbit');
            $table->string('isbn', 20)->unique();
            $table->integer('stok');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('buku');
        Schema::dropIfExists('pengarang');
        Schema::dropIfExists('penerbit');
    }
};