<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sekolah extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'sekolah';

    protected $fillable = [
        'id_yayasan',
        'sekolah',
        'alamat',
    ];

    protected $casts = [
        'id_yayasan' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function yayasan()
    {
        return $this->belongsTo(Yayasan::class, 'id_yayasan');
    }
}
