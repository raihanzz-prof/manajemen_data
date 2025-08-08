<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $fillable = [
        'nama',
        'kelas',
        'jurusan',
    ];

    public static function rules()
    {
        return [
            'nama' => 'required|string|max:100',
            'kelas' => 'required|string|max:20',
            'jurusan' => 'required|string|max:50',
        ];
    }   
}
