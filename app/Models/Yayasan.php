<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Yayasan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'yayasan';

    protected $fillable = [
        'yayasan',
        'alamat',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function sekolah()
    {
        return $this->hasMany(Sekolah::class, 'id_yayasan');
    }
}
