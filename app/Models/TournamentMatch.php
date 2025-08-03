<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TournamentMatch extends Model

{
    use HasFactory;

    protected $fillable = [
        'tournament_id', 'team1_id', 'team2_id',
        'jadwal_pertandingan', 'status',
        'skor_team1', 'skor_team2'
    ];

    public function tournament()
    {
        return $this->belongsTo(TournamentMatch::class);
    }

    public function team1()
    {
        return $this->belongsTo(Team::class, 'team1_id');
    }

    public function team2()
    {
        return $this->belongsTo(Team::class, 'team2_id');
    }
}

