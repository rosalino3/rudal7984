<?php 
 namespace App\Filament\Resources\PropertyResource\RelationManagers;

 use Filament\Forms;
 use Filament\Tables;
 use Filament\Resources\RelationManagers\RelationManager;
 
 class PropertyImagesRelationManager extends RelationManager
 {
     protected static string $relationship = 'images';
 
     public function form(Forms\Form $form): Forms\Form
     {
         return $form->schema([
             Forms\Components\FileUpload::make('image_path')
                 ->image()
                 ->directory('properties')
                 ->required(),
 
             Forms\Components\Toggle::make('is_primary')
                 ->default(false),
 
             Forms\Components\TextInput::make('sort_order')
                 ->numeric()
                 ->default(0),
         ]);
     }
 
     public function table(Tables\Table $table): Tables\Table
     {
         return $table->columns([
             Tables\Columns\ImageColumn::make('image_path'),
             Tables\Columns\IconColumn::make('is_primary')->boolean(),
             Tables\Columns\TextColumn::make('sort_order'),
         ]);
     }
 }