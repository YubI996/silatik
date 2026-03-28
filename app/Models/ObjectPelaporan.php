<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Pkt\StarterKit\Traits\HasCreatedUpdatedBy;

class ObjectPelaporan extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'ms_object_pelaporans';
    protected $primaryKey = 'ms_object_pelaporan_id';
    protected $guarded = ['ms_object_pelaporan_id'];
    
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
    // public function uniqueIds(): array
    // {
    //     return ['ms_object_pelaporan_uuid'];
    // }
}
