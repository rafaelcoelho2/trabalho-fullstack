<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    use HasFactory;

    // Define a tabela caso o nome não seja o padrão (user_profiles)
    protected $table = 'user_profiles';

    // Permite o preenchimento em massa desses campos
    protected $fillable = [
        'nome', 
        'email'
    ];
}