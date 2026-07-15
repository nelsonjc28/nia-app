<?php

namespace App\Models;

use App\Support\BackblazeLessonMediaUrl;
use Illuminate\Database\Eloquent\Factories\BelongsToRelationship;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class EnlistLesson extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'id',
        'status_lesson_id',
        'enlist_id',
        'lesson_id',
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function enlist()
    {
        return $this->belongsTo(Enlist::class);
    }
    public function statusLesson()
    {
        return $this->belongsTo(StatusLesson::class);
    }

    public function activityAnswer()
    {
        return $this->hasMany(ActivityAnswer::class);
    }
    public function activityNotification()
    {
        return $this->hasMany(ActivityNotification::class);
    }

    public function activityImage()
    {
        return $this->hasMany(Image::class);
    }

    public function anotherFile()
    {
        return $this->morphOne(AnotherFile::class, 'anotherFileable');
    }
    public function pdf()
    {
        return $this->hasOne(Pdf::class, 'pdfable_id', 'id');
    }

    /**
     * Último archivo subido por el estudiante en esta lección inscrita (actividad tipo archivo).
     *
     * @return array{key: string, download_name: string}|null key = ruta en el disco (B2/S3), download_name = nombre sugerido
     */
    public function latestStudentActivityFile(): ?array
    {
        $fileImg = Image::where('imageable_type', self::class)
            ->where('imageable_id', $this->id)
            ->orderByDesc('id')
            ->first();

        $fileComp = Compressed::where('compressedable_type', self::class)
            ->where('compressedable_id', $this->id)
            ->orderByDesc('id')
            ->first();

        $filePdf = Pdf::where('pdfable_type', self::class)
            ->where('pdfable_id', $this->id)
            ->orderByDesc('id')
            ->first();

        $fileAnother = AnotherFile::where('another_fileable_type', self::class)
            ->where('another_fileable_id', $this->id)
            ->orderByDesc('id')
            ->first();

        $masReciente = collect([$fileImg, $fileComp, $filePdf, $fileAnother])
            ->filter()
            ->sortByDesc('created_at')
            ->first();

        if (!$masReciente) {
            return null;
        }

        $fileName = null;
        if ($masReciente instanceof Image) {
            $fileName = $masReciente->image;
        } elseif ($masReciente instanceof Pdf) {
            $fileName = $masReciente->url;
        } elseif ($masReciente instanceof Compressed) {
            $fileName = $masReciente->url;
        } elseif ($masReciente instanceof AnotherFile) {
            $fileName = $masReciente->url;
        }

        if ($fileName === null || $fileName === '') {
            return null;
        }

        $key = BackblazeLessonMediaUrl::resolveStudentActivityFileKey($fileName);
        if ($key === null) {
            return null;
        }

        return [
            'key' => $key,
            'download_name' => basename($fileName),
        ];
    }
}
