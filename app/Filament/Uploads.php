<?php

namespace App\Filament;

use Filament\Forms\Components\FileUpload;

// Vienādi failu lauki visām admin formām, lai noteikumi ir vienā vietā.
class Uploads
{
    // Tikai formāti, ko rāda visi pārlūki. HEIC no iPhone pārlūks neattēlo.
    public const IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

    public const AUDIO_TYPES = ['audio/mpeg', 'audio/mp3', 'audio/x-mp3', 'audio/mp4', 'audio/x-m4a', 'audio/ogg', 'audio/wav', 'audio/x-wav'];

    public static function image(string $field, string $directory): FileUpload
    {
        return FileUpload::make($field)
            ->image()
            ->acceptedFileTypes(self::IMAGE_TYPES)
            ->disk('public')
            ->directory($directory)
            ->visibility('public')
            ->maxSize(4096)
            ->helperText('JPG, PNG, WebP or GIF, up to 4 MB.');
    }

    public static function audio(string $field): FileUpload
    {
        return FileUpload::make($field)
            ->acceptedFileTypes(self::AUDIO_TYPES)
            ->disk('public')
            ->directory('audio')
            ->visibility('public')
            ->maxSize(15360)
            ->helperText('MP3, M4A, OGG or WAV, up to 15 MB.');
    }
}
