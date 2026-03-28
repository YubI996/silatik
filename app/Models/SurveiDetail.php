<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Pkt\StarterKit\Traits\HasCreatedUpdatedBy;

class SurveiDetail extends Model
{
    use HasFactory, HasUuids, SoftDeletes;
    protected $table = 'tr_survei_details';
    protected $primaryKey = 'tr_survei_detail_id';
    protected $guarded = ['tr_survei_detail_id', 'tr_survei_detail_uuid'];
    
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        // ...
    ];

    /**
     * Get the columns that should receive a unique identifier.
     *
     * @return array<int, string>
     */
    public function uniqueIds(): array
    {
        return ['tr_survei_detail_uuid'];
    }
}
