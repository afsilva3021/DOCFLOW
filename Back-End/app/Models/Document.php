<?php

namespace App\Models;

use iLLuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'content',
        'template_id',
        'status',
        'signature_data'
    ];

    protected $casts = [
        'signature_data' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

//    public function template()
//     {
//         return $this->belongsTo(Template::class);
//     }
}
