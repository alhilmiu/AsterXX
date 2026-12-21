<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Media extends Model
{
    use HasFactory;

    protected $table = 'media';

    protected $fillable = [
        'disk',
        'path',
        'original_name',
        'file_name',
        'mime_type',
        'extension',
        'size',
        'alt_text',
        'uploaded_by',
        'collection',
        'model_type',
        'model_id',
    ];

    protected $casts = [
        'size' => 'integer',
    ];

    public function model(): MorphTo
    {
        return $this->morphTo();
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getFilePathAttribute(): ?string
    {
        return $this->path;
    }

    public function getFileSizeAttribute(): ?int
    {
        return $this->size;
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }

    /**
     * Helper to store an uploaded file into public storage and create a Media record.
     */
    public static function uploadFile(UploadedFile $file, string $directory = 'uploads', ?string $collection = null, ?string $altText = null, ?Model $relatedModel = null): self
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin');
        $fileName = Str::uuid()->toString() . '.' . $ext;
        $storedPath = \App\Support\AsterMedia::save($file, $directory, $fileName);

        return self::create([
            'disk' => 'public',
            'path' => $storedPath,
            'original_name' => $file->getClientOriginalName(),
            'file_name' => $fileName,
            'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
            'extension' => $ext,
            'size' => $file->getSize() ?: 0,
            'alt_text' => $altText,
            'uploaded_by' => Auth::id(),
            'collection' => $collection,
            'model_type' => $relatedModel ? $relatedModel->getMorphClass() : null,
            'model_id' => $relatedModel ? $relatedModel->getKey() : null,
        ]);
    }
}
