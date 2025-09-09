<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class OrderAdditionalsDetaile extends Model
{
    protected $fillable = [
        'additional_type',
        'title',
        'description',
        'file_path',
        'order_id',
    ];


    protected $appends = ['file_name', 'file_size', 'download_url'];

    public function getFileNameAttribute()
    {
        return $this->file_path ? basename($this->file_path) : null;
    }

    public function getFileSizeAttribute()
    {
        if ($this->file_path && Storage::exists($this->file_path)) {
            return Storage::size($this->file_path);
        }
        return null;
    }

    public function getDownloadUrlAttribute()
    {
        return $this->file_path ? asset('storage/' . $this->file_path) : null;
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }



    protected static function booted()
    {
        static::deleting(function ($detail) {
            if ($detail->file_path && Storage::disk('public')->exists($detail->file_path)) {
                Storage::disk('public')->delete($detail->file_path);
            }
        });
    }
}
