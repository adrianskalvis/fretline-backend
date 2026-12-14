<?php

namespace App\Filament\Resources\Courses\Schemas;

use App\Models\Course;
use App\Models\Song;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required()->maxLength(255),
                TextInput::make('teacher')->required()->maxLength(100),
                Select::make('topic')->options(array_combine(Course::TOPICS, Course::TOPICS))->required(),
                Select::make('level')->options(Song::DIFFICULTIES)->required()->default('beginner'),
                Textarea::make('description')->required()->rows(4)->columnSpanFull(),
                FileUpload::make('cover')->image()->disk('public')->directory('courses')->visibility('public')->maxSize(2048),
                Toggle::make('is_published')->label('Published')->default(true),
            ]);
    }
}
