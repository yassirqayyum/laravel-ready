<?php

namespace App\Filament\Pages;

use Filament\Tables;
use Filament\Pages\Page;

use Filament\Actions\Action;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use BackedEnum;
use UnitEnum;


class AuditLogs extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-shield-check';


    protected static string|UnitEnum|null $navigationGroup = 'Security';
    protected string                      $view            = 'filament.pages.audit-logs';
    public $audits;

    protected function getTableQuery()
    {
        return \OwenIt\Auditing\Models\Audit::query()
                                            ->with(['user'])
                                            ->latest();
    }

    protected function getTableColumns(): array
    {
        return [

            Tables\Columns\TextColumn::make('actor')
                                     ->label('User')
                                     ->state(fn ($record) => $record->user?->name ?? 'System')
                                     ->searchable(query: function ($query, $search) {

                                         // SAFE search without cross-db SQL join issues
                                         $query->where(function ($q) use ($search) {

                                             $q->whereHas('user', function ($uq) use ($search) {
                                                 $uq->where('name', 'like', "%{$search}%");
                                             });

                                         });

                                     }),

            Tables\Columns\TextColumn::make('user_type')
                                     ->label('Actor Type')
                                     ->badge()
                                     ->color(fn ($state) => match ($state) {
                                         \App\Models\User::class => 'success',
                                         \App\Models\Applicant::class => 'warning',
                                         default => 'gray',
                                     }),

            Tables\Columns\TextColumn::make('event')
                                     ->badge()
                                     ->color(fn (string $state) => match ($state) {
                                         'created' => 'success',
                                         'updated' => 'warning',
                                         'deleted' => 'danger',
                                         'restored' => 'info',
                                         default => 'gray',
                                     }),

            Tables\Columns\TextColumn::make('model')
                                     ->label('Model')
                                     ->state(fn ($record) => class_basename($record->auditable_type))
                                     ->searchable(),

            Tables\Columns\TextColumn::make('auditable_id')
                                     ->label('Record ID')
                                     ->sortable(),

            Tables\Columns\TextColumn::make('created_at')
                                     ->label('Date')
                                     ->dateTime()
                                     ->sortable(),
        ];
    }
    protected function getTableFilters(): array
    {
        return [

            Tables\Filters\SelectFilter::make('event')
                                       ->options([
                                           'created' => 'Created',
                                           'updated' => 'Updated',
                                           'deleted' => 'Deleted',
                                           'restored' => 'Restored',
                                       ]),

            Tables\Filters\SelectFilter::make('user_type')
                                       ->label('Actor Type')
                                       ->options([
                                           \App\Models\User::class => 'User',
                                           \App\Models\Applicant::class => 'Applicant',
                                       ]),

            Tables\Filters\SelectFilter::make('auditable_type')
                                       ->label('Module')
                                       ->options([
                                           \App\Models\User::class => 'User Module',
                                           \App\Models\Applicant::class => 'Applicant Module',
                                       ]),

            Tables\Filters\Filter::make('today')
                                 ->query(fn ($query) => $query->whereDate('created_at', today())),

            Tables\Filters\Filter::make('this_week')
                                 ->query(fn ($query) => $query->whereBetween('created_at', [
                                     now()->startOfWeek(),
                                     now()->endOfWeek(),
                                 ])),

            Tables\Filters\Filter::make('this_month')
                                 ->query(fn ($query) => $query->whereMonth('created_at', now()->month)),
        ];
    }


    protected function getTableActions(): array
    {
        return [
            Action::make('view')
                  ->label('View')
                  ->icon('heroicon-o-eye')
                  ->modalHeading('Audit Details')
                  ->modalWidth('xl')
                  ->modalContent(fn ($record) => view(
                      'filament.pages.audit-view',
                      ['audit' => $record]
                  )),
        ];
    }
}
