<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;
use UnitEnum;

class ErrorLogs extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';


    protected static string|UnitEnum|null $navigationGroup = 'Security';
    protected string                      $view            = 'filament.pages.error-logs';

    public function mount(): void
    {
        redirect()->route('log-viewer.index');
    }

}
