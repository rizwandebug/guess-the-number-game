<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use App\Models\GameGuess;

#[Fillable('min_number','max_number','secret_number','attempts','status',
)]
class Game extends Model
{

    protected function casts(): array
    {
        return [
        'min_number' => 'integer',
        'max_number' => 'integer',
        'secret_number' => 'integer',
        'attempts' => 'integer',

        ];
    }
    public function guesses()
{
    return $this->hasMany(GameGuess::class);
}
}
