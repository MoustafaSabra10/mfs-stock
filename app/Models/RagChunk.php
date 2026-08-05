<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RagChunk extends Model
{
    protected $fillable = ['chunk_type', 'source_id', 'content', 'embedding'];

    /** Decode the stored JSON embedding into a PHP float array. */
    public function getEmbeddingArrayAttribute(): array
    {
        return $this->embedding ? json_decode($this->embedding, true) : [];
    }
}
