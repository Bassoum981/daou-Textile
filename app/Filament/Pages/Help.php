<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

/**
 * Guide d'utilisation du back-office (livrable du cahier des charges) : fiches courtes en mots simples.
 */
class Help extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQuestionMarkCircle;

    protected static ?int $navigationSort = 99;

    protected static ?string $navigationLabel = 'Aide';

    protected static ?string $title = 'Aide : comment faire ?';

    protected static ?string $slug = 'aide';

    protected string $view = 'filament.pages.help';
}
