<?php

namespace App\Filament\Resources\Circulars\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CircularForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('school_id')
                    ->relationship('school', 'name')
                    ->required(),
                TextInput::make('created_by')
                    ->required()
                    ->numeric(),
                TextInput::make('title')
                    ->required(),
                Select::make('category')
                    ->options([
            'circular' => 'Circular',
            'notice' => 'Notice',
            'holiday' => 'Holiday',
            'exam' => 'Exam',
            'event' => 'Event',
            'policy' => 'Policy',
        ])
                    ->default('circular')
                    ->required(),
                Textarea::make('body')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('attachment_path'),
                Toggle::make('requires_acknowledgement')
                    ->required(),
                DatePicker::make('ack_deadline'),
                DateTimePicker::make('published_at'),
            ]);
    }
}
