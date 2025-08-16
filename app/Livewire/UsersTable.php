<?php

namespace App\Livewire;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\User;
use Rappasoft\LaravelLivewireTables\Views\Columns\ButtonGroupColumn;
use Rappasoft\LaravelLivewireTables\Views\Columns\LinkColumn;
use Illuminate\Support\Facades\Hash;

class UsersTable extends DataTableComponent
{
    protected $model = User::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setSearchDebounce(1000);
        // $this->setRefreshVisible();
    }

    public function bulkActions(): array
    {
        return [
            'export' => 'Export',
        ];
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->searchable()
                ->sortable(),
            Column::make("Name", "name")
                ->searchable()
                ->sortable(),
            Column::make("Email", "email")
                ->searchable()
                ->sortable(),
            Column::make("Username", "username")
                ->searchable()
                ->sortable(),
            Column::make("Cc", "cc")
                ->sortable(),
            Column::make("Created at", "created_at")
                ->collapseAlways()
                ->sortable(),
            Column::make("Updated at", "updated_at")
                ->collapseAlways()
                ->sortable(),

            ButtonGroupColumn::make('Actions')
                ->attributes(function ($row) {
                    return [
                        'class' => 'space-x-2',
                    ];
                })
                ->buttons([
                    LinkColumn::make('Reset Password')
                        ->title(fn ($row) => 'Reset Password')
                        ->location(fn ($row) => '#')
                        ->attributes(function ($row) {
                            return [
                                'class' => 'underline text-red-500 hover:no-underline cursor-pointer',
                                'wire:click' => "resetPassword($row->id)",
                                'wire:confirm' => "Are you sure you want to reset this user's password to the default password 'Password#123'?"
                            ];
                        }),
                ]),
        ];
    }


    public function resetPassword(User $user)
    {
        $user->password = Hash::make('Password#123');
        $user->save();
    }
}
