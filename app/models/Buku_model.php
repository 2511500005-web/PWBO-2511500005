<?php

class Buku_model extends Model {
    protected static $tabel = 'buku';
    protected static $fillable = ['judul', 'pengarang_id', 'penerbit_id', 'kategori', 'tahun_terbit', 'isbn', 'stok', 'deskripsi'];
    protected static $unik = ['isbn'];
    protected static $foreign = ['penerbit_id' => 'Penerbit_model', 'pengarang_id' => 'Pengarang_model'];

    public function penerbit() {
        return $this->belongsTo('Penerbit_model', 'penerbit_id');
    }

    public function pengarang() {
        return $this->belongsTo('Pengarang_model', 'pengarang_id');
    }
}