<?php

namespace App\Filament\Resources\CarModels\Schemas;

use App\Models\CarImage;
use App\Models\CarModel;
use App\Models\CarSpecification;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CarModelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('CarModelTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Informasi Dasar')
                            ->columns(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama Model')
                                    ->placeholder('Contoh: Wuling Air ev')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (?string $state, Set $set, string $operation): void {
                                        if ($operation === 'create' && filled($state)) {
                                            $set('slug', Str::slug($state));
                                        }
                                    }),
                                TextInput::make('slug')
                                    ->label('Slug URL')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(255),
                                Select::make('category')
                                    ->label('Kategori Powertrain')
                                    ->options(CarModel::CATEGORIES)
                                    ->required()
                                    ->native(false),
                                TextInput::make('starting_price')
                                    ->label('Harga Mulai (OTR)')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->required()
                                    ->minValue(0)
                                    ->default(0),
                                TextInput::make('tagline')
                                    ->label('Tagline Singkat')
                                    ->placeholder('Contoh: Drive For A Green Life')
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                                Textarea::make('description')
                                    ->label('Deskripsi Lengkap')
                                    ->rows(4)
                                    ->columnSpanFull(),
                                Toggle::make('is_published')
                                    ->label('Publikasikan ke Katalog Publik')
                                    ->default(false)
                                    ->helperText('Aktifkan agar unit ini tampil di halaman katalog customer.'),
                            ]),
                        Tab::make('Varian & Harga')
                            ->schema([
                                Repeater::make('variants')
                                    ->label('Daftar Varian')
                                    ->relationship()
                                    ->orderColumn('sort_order')
                                    ->collapsible()
                                    ->cloneable()
                                    ->defaultItems(0)
                                    ->addActionLabel('Tambah Varian')
                                    ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('Nama Varian / Tipe')
                                            ->placeholder('Contoh: Long Range')
                                            ->required()
                                            ->maxLength(255),
                                        TextInput::make('price_otr')
                                            ->label('Harga OTR')
                                            ->numeric()
                                            ->prefix('Rp')
                                            ->required()
                                            ->minValue(0),
                                        TextInput::make('transmission')
                                            ->label('Transmisi')
                                            ->placeholder('Contoh: Single Reduction Gear / CVT')
                                            ->maxLength(255),
                                        TextInput::make('powertrain_detail')
                                            ->label('Detail Baterai / Mesin')
                                            ->placeholder('Contoh: 26.7 kWh LFP / 1.5L Turbo')
                                            ->maxLength(255),
                                        TextInput::make('power_output')
                                            ->label('Tenaga / Torsi')
                                            ->placeholder('Contoh: 30 kW / 110 Nm')
                                            ->maxLength(255),
                                        TextInput::make('range_or_efficiency')
                                            ->label('Jarak Tempuh / Efisiensi')
                                            ->placeholder('Contoh: 300 km')
                                            ->maxLength(255),
                                        TextInput::make('seat_capacity')
                                            ->label('Kapasitas Kursi')
                                            ->numeric()
                                            ->minValue(1)
                                            ->maxValue(20),
                                        Toggle::make('is_active')
                                            ->label('Varian Aktif')
                                            ->default(true)
                                            ->inline(false),
                                    ]),
                            ]),
                        Tab::make('Spesifikasi')
                            ->schema([
                                Repeater::make('specifications')
                                    ->label('Spesifikasi Teknis')
                                    ->relationship()
                                    ->orderColumn('sort_order')
                                    ->collapsible()
                                    ->defaultItems(0)
                                    ->addActionLabel('Tambah Spesifikasi')
                                    ->itemLabel(fn (array $state): ?string => trim(($state['group_name'] ?? '').' - '.($state['spec_label'] ?? ''), ' -') ?: null)
                                    ->columns(3)
                                    ->schema([
                                        Select::make('group_name')
                                            ->label('Grup')
                                            ->options(CarSpecification::GROUPS)
                                            ->required()
                                            ->searchable()
                                            ->native(false),
                                        TextInput::make('spec_label')
                                            ->label('Label Spesifikasi')
                                            ->placeholder('Contoh: Kapasitas Baterai')
                                            ->required()
                                            ->maxLength(255),
                                        TextInput::make('spec_value')
                                            ->label('Nilai')
                                            ->placeholder('Contoh: 26.7 kWh')
                                            ->required()
                                            ->maxLength(255),
                                    ]),
                            ]),
                        Tab::make('Warna & Galeri Foto')
                            ->schema([
                                Section::make('Pilihan Warna Unit')
                                    ->schema([
                                        Repeater::make('colors')
                                            ->label('Daftar Warna')
                                            ->relationship()
                                            ->orderColumn('sort_order')
                                            ->grid(2)
                                            ->defaultItems(0)
                                            ->addActionLabel('Tambah Warna')
                                            ->itemLabel(fn (array $state): ?string => $state['color_name'] ?? null)
                                            ->columns(2)
                                            ->schema([
                                                TextInput::make('color_name')
                                                    ->label('Nama Warna')
                                                    ->placeholder('Contoh: Pristine White')
                                                    ->required()
                                                    ->maxLength(255),
                                                ColorPicker::make('hex_code')
                                                    ->label('Kode Warna (Hex)')
                                                    ->required()
                                                    ->regex('/^#[0-9A-Fa-f]{6}$/'),
                                            ]),
                                    ]),
                                Section::make('Galeri Foto Kendaraan')
                                    ->description('Maksimal 3 MB per foto (JPG, PNG, atau WebP).')
                                    ->schema([
                                        Repeater::make('images')
                                            ->label('Daftar Foto')
                                            ->relationship()
                                            ->orderColumn('sort_order')
                                            ->collapsible()
                                            ->defaultItems(0)
                                            ->addActionLabel('Tambah Foto')
                                            ->itemLabel(fn (array $state): ?string => $state['caption'] ?? ($state['image_type'] ?? 'Foto'))
                                            ->columns(2)
                                            ->schema([
                                                FileUpload::make('image_path')
                                                    ->label('File Foto')
                                                    ->image()
                                                    ->disk('public')
                                                    ->directory('car-images')
                                                    ->visibility('public')
                                                    ->maxSize(3072)
                                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                                    ->required()
                                                    ->columnSpanFull(),
                                                Select::make('image_type')
                                                    ->label('Tipe Foto')
                                                    ->options(CarImage::TYPES)
                                                    ->required()
                                                    ->default('exterior')
                                                    ->native(false),
                                                Select::make('car_color_id')
                                                    ->label('Terkait Warna (Opsional)')
                                                    ->options(function (mixed $livewire, ?CarImage $record): array {
                                                        $carModel = match (true) {
                                                            $livewire instanceof EditRecord => $livewire->getRecord(),
                                                            $record instanceof CarImage => $record->carModel,
                                                            default => null,
                                                        };

                                                        if (! $carModel instanceof CarModel) {
                                                            return [];
                                                        }

                                                        return $carModel->colors()
                                                            ->pluck('color_name', 'id')
                                                            ->all();
                                                    })
                                                    ->searchable()
                                                    ->placeholder('Umum / semua warna')
                                                    ->helperText('Simpan daftar warna terlebih dahulu lalu edit unit untuk menautkan foto ke warna spesifik.')
                                                    ->native(false),
                                                TextInput::make('caption')
                                                    ->label('Caption Foto')
                                                    ->maxLength(255),
                                                Toggle::make('is_primary')
                                                    ->label('Jadikan Foto Utama')
                                                    ->default(false)
                                                    ->inline(false),
                                            ]),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
