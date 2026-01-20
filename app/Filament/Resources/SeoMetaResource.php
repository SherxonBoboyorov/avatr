<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SeoMetaResource\Pages;
use App\Models\SeoMeta;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SeoMetaResource extends Resource
{
    protected static ?string $model = SeoMeta::class;
    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';
    protected static ?string $navigationLabel = 'SEO Sahifalar';
    protected static ?string $modelLabel = 'SEO Sahifa';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Sahifa ma\'lumotlari')
                    ->schema([
                        Forms\Components\TextInput::make('page_name')
                            ->label('Sahifa nomi')
                            ->required()
                            ->placeholder('Главная страница'),

                        Forms\Components\TextInput::make('page_path')
                            ->label('Sahifa yo\'li')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->placeholder('/index.html')
                            ->helperText('Masalan: /index.html, /avatr-06/index.html'),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Faol')
                            ->default(true),
                    ])->columns(2),

                Forms\Components\Section::make('Meta Tags')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Title')
                            ->required()
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('description')
                            ->label('Meta Description')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('keywords')
                            ->label('Meta Keywords')
                            ->rows(2)
                            ->helperText('Vergul bilan ajrating')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Open Graph (Social Media)')
                    ->schema([
                        Forms\Components\TextInput::make('og_title')
                            ->label('OG Title')
                            ->helperText('Bo\'sh qoldirsangiz, oddiy title ishlatiladi')
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('og_description')
                            ->label('OG Description')
                            ->rows(3)
                            ->helperText('Bo\'sh qoldirsangiz, oddiy description ishlatiladi')
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('og_image')
                            ->label('OG Image')
                            ->image()
                            ->directory('seo-images')
                            ->helperText('Tavsiya: 1200x630px')
                            ->columnSpanFull(),
                    ])->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('page_name')
                    ->label('Sahifa')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('page_path')
                    ->label('Yo\'l')
                    ->searchable()
                    ->copyable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Faol')
                    ->boolean(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Yangilangan')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Faol sahifalar'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSeoMetas::route('/'),
            'create' => Pages\CreateSeoMeta::route('/create'),
            'edit' => Pages\EditSeoMeta::route('/{record}/edit'),
        ];
    }
}
