<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $fillable = ['user_id'];

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function vaultItems()
    {
        return $this->hasMany(VaultItem::class);
    }
}
