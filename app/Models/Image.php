<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'file_path', // Lokasi gambar
        'file_type', // Jenis file (image)
        'comment_id', // Relasi ke komentar
    ];

    // Relasi ke model Comment
    public function comment()
    {
        return $this->belongsTo(Comment::class);
    }
}
