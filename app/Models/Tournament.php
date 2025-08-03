<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\TournamentMatch;
class Tournament extends Model
{
    use HasFactory;

    protected $fillable = ['nama_turnamen', 'game', 'tipe', 'peraturan'];

    public function event()
    {
        return $this->belongsTo(events::class);
    }

    public function teams()
    {
        return $this->hasMany(Team::class);
    }

    public function matches()
    {
        return $this->hasMany(TournamentMatch::class);
    }
}
