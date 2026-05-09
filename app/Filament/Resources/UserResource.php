<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon  = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Manajemen Pengguna';
    protected static ?string $navigationGroup = 'Sistem';
    protected static ?int    $navigationSort  = 20;
    protected static ?string $modelLabel      = 'Pengguna';
    protected static ?string $pluralModelLabel = 'Manajemen Pengguna';

    // Hanya super_admin yang bisa melihat menu ini
    public static function canAccess(): bool
    {
        return Auth::user()?->role === 'super_admin';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Akun')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Select::make('role')
                            ->options([
                                'super_admin' => '🛡️ Super Admin',
                                'pengurus'    => '👤 Pengurus Lab',
                            ])
                            ->required()
                            ->default('pengurus')
                            ->live()
                            ->helperText('Super Admin dapat mengakses dan mengelola semua lab.'),

                        Select::make('lokasi_id')
                            ->label('Lab yang Dikelola')
                            ->relationship('lokasi', 'nama_ruangan')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->visible(fn (Forms\Get $get) => $get('role') === 'pengurus')
                            ->helperText('Pengurus hanya dapat mengelola aset di lab ini.'),
                    ])->columns(2),

                Section::make('Password')
                    ->schema([
                        TextInput::make('password')
                            ->password()
                            ->revealable()
                            ->required(fn (string $operation) => $operation === 'create')
                            ->dehydrateStateUsing(fn ($state) => filled($state) ? Hash::make($state) : null)
                            ->dehydrated(fn ($state) => filled($state))
                            ->helperText('Kosongkan jika tidak ingin mengubah password (saat edit).')
                            ->minLength(8),

                        TextInput::make('password_confirmation')
                            ->password()
                            ->revealable()
                            ->same('password')
                            ->required(fn (string $operation) => $operation === 'create')
                            ->dehydrated(false)
                            ->helperText('Ketik ulang password untuk konfirmasi.'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('email')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->icon('heroicon-m-envelope'),

                TextColumn::make('role')
                    ->label('Role')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'super_admin' => 'danger',
                        'pengurus'    => 'primary',
                        default       => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'super_admin' => '🛡️ Super Admin',
                        'pengurus'    => '👤 Pengurus',
                        default       => $state,
                    }),

                TextColumn::make('lokasi.nama_ruangan')
                    ->label('Lab')
                    ->badge()
                    ->color('info')
                    ->placeholder('— Semua Lab —'),

                TextColumn::make('created_at')
                    ->label('Bergabung')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->options([
                        'super_admin' => 'Super Admin',
                        'pengurus'    => 'Pengurus',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(function (User $record) {
                        // Jangan hapus diri sendiri
                        if ($record->id === Auth::id()) {
                            \Filament\Notifications\Notification::make()
                                ->title('Tidak bisa menghapus akun sendiri!')
                                ->danger()
                                ->send();
                            $this->halt();
                        }
                    }),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit'   => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
