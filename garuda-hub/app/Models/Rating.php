<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = [
        'bid_id', 'project_id', 'client_id', 'developer_id', 'score', 'comment',
    ];

    public function bid()
    {
        return $this->belongsTo(Bid::class);
    }

    public function developer()
    {
        return $this->belongsTo(User::class, 'developer_id');
    }
}
