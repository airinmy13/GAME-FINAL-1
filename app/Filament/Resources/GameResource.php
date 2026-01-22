<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GameResource\Pages;
use App\Filament\Resources\GameResource\RelationManagers;
use App\Models\Game;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class GameResource extends Resource
{
    protected static ?string $model = Game::class;

    protected static ?string $navigationIcon = 'heroicon-o-puzzle-piece';

    protected static ?string $navigationLabel = 'Games';

    protected static ?string $modelLabel = 'Game';

    protected static ?string $pluralModelLabel = 'Games';

    protected static ?string $navigationGroup = 'Manajemen Game';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Game')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Judul Game')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(
                                fn(string $operation, $state, Forms\Set $set) =>
                                $operation === 'create' ? $set('slug', Str::slug($state)) : null
                            ),

                        Forms\Components\TextInput::make('slug')
                            ->label('Slug (URL)')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('URL-friendly version dari judul'),

                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\Select::make('category')
                            ->label('Kategori')
                            ->options([
                                'matematika' => 'Matematika',
                                'bahasa' => 'Bahasa Indonesia',
                                'ipa' => 'IPA',
                                'ips' => 'IPS',
                                'umum' => 'Pengetahuan Umum',
                            ])
                            ->searchable(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Template Game')
                    ->description('Pilih template yang sudah dibuat admin atau buat custom')
                    ->schema([
                        Forms\Components\Select::make('template_id')
                            ->label('Pilih Template')
                            ->relationship('template', 'name')
                            ->searchable()
                            ->preload()
                            ->live()
                            ->helperText('Pilih template game yang sudah dibuat admin')
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                if ($state) {
                                    $template = \App\Models\GameTemplate::find($state);
                                    if ($template) {
                                        $set('html_template', $template->html_template);
                                        $set('css_style', $template->css_style);
                                        $set('js_code', $template->js_code);
                                    }
                                }
                            }),

                        Forms\Components\Textarea::make('config_data')
                            ->label('Konfigurasi Template')
                            ->rows(5)
                            ->visible(fn(Forms\Get $get) => $get('template_id'))
                            ->helperText('Masukkan konfigurasi dalam format JSON sesuai template')
                            ->placeholder('{"timer": 60, "questions_per_game": 10}')
                            ->columnSpanFull(),

                        Forms\Components\Placeholder::make('template_preview')
                            ->label('Preview Template')
                            ->content(function (Forms\Get $get) {
                                if ($get('template_id')) {
                                    $template = \App\Models\GameTemplate::find($get('template_id'));
                                    if ($template) {
                                        return new \Illuminate\Support\HtmlString(
                                            '<div class="p-4 bg-gray-100 dark:bg-gray-800 rounded-lg">' .
                                            '<p class="text-sm font-semibold mb-2">' . $template->name . '</p>' .
                                            '<p class="text-xs text-gray-600 dark:text-gray-400">' . $template->description . '</p>' .
                                            '<p class="text-xs text-gray-500 mt-2">Jenis: ' . ($template->template_type ?? 'N/A') . '</p>' .
                                            '</div>'
                                        );
                                    }
                                }
                                return 'Pilih template untuk melihat preview';
                            })
                            ->visible(fn(Forms\Get $get) => $get('template_id'))
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('Media')
                    ->schema([
                        Forms\Components\FileUpload::make('thumbnail')
                            ->label('Thumbnail')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '16:9',
                                '4:3',
                                '1:1',
                            ])
                            ->directory('games/thumbnails')
                            ->maxSize(2048)
                            ->helperText('Maksimal 2MB. Rekomendasi: 800x600px'),

                        Forms\Components\FileUpload::make('game_images')
                            ->label('Gambar Game')
                            ->image()
                            ->multiple()
                            ->directory('games/images')
                            ->maxSize(2048)
                            ->maxFiles(5)
                            ->helperText('Upload hingga 5 gambar untuk game'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Template Custom')
                    ->schema([
                        Forms\Components\Toggle::make('custom_template_enabled')
                            ->label('Gunakan Template Custom')
                            ->live()
                            ->helperText('Aktifkan jika ingin menggunakan HTML/CSS/JS custom'),

                        Forms\Components\Textarea::make('html_template')
                            ->label('HTML Template')
                            ->rows(5)
                            ->visible(fn(Forms\Get $get) => $get('custom_template_enabled')),

                        Forms\Components\Textarea::make('css_style')
                            ->label('CSS Style')
                            ->rows(5)
                            ->visible(fn(Forms\Get $get) => $get('custom_template_enabled')),

                        Forms\Components\Textarea::make('js_code')
                            ->label('JavaScript Code')
                            ->rows(5)
                            ->visible(fn(Forms\Get $get) => $get('custom_template_enabled')),
                    ])
                    ->collapsed()
                    ->columnSpanFull(),

                Forms\Components\Section::make('Pengaturan')
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true)
                            ->helperText('Game hanya muncul jika aktif'),

                        Forms\Components\TextInput::make('order')
                            ->label('Urutan Tampilan')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->helperText('Semakin kecil angka, semakin di atas'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail')
                    ->label('Thumbnail')
                    ->circular()
                    ->defaultImageUrl(url('/images/default-game.png')),

                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('template.name')
                    ->label('Template')
                    ->badge()
                    ->color('primary')
                    ->icon('heroicon-o-puzzle-piece')
                    ->default('Custom')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->colors([
                        'primary' => 'matematika',
                        'success' => 'bahasa',
                        'warning' => 'ipa',
                        'danger' => 'ips',
                        'info' => 'umum',
                    ])
                    ->searchable(),

                Tables\Columns\TextColumn::make('questions_count')
                    ->label('Jumlah Soal')
                    ->counts('questions')
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('order')
                    ->label('Urutan')
                    ->sortable(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label('Kategori')
                    ->options([
                        'matematika' => 'Matematika',
                        'bahasa' => 'Bahasa Indonesia',
                        'ipa' => 'IPA',
                        'ips' => 'IPS',
                        'umum' => 'Pengetahuan Umum',
                    ]),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status')
                    ->placeholder('Semua')
                    ->trueLabel('Aktif')
                    ->falseLabel('Nonaktif'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('order', 'asc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGames::route('/'),
            'create' => Pages\CreateGame::route('/create'),
            'view' => Pages\ViewGame::route('/{record}'),
            'edit' => Pages\EditGame::route('/{record}/edit'),
        ];
    }
}
