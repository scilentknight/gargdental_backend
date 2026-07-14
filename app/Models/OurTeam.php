<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OurTeam extends Model
{
    use HasFactory;

    protected $table = 'our_team';

    protected $fillable = [
        'team_name',
        'team_role',
        'team_image',
        'team_linkedin',
        'team_email',
        'status',
    ];
    
     // Accessor for full image URL
    public function getTeamImageUrlAttribute()
{
    if (!empty($this->team_image)) {
        return Helpers::get_full_url('backend/our-team', $this->team_image, 'public');
    }
    return Helpers::get_full_url('default', null, 'public');
}
}
