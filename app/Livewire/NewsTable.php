<?php

namespace App\Livewire;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\News;
use Illuminate\Notifications\Action;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Rappasoft\LaravelLivewireTables\Views\Columns\ButtonGroupColumn;
use Rappasoft\LaravelLivewireTables\Views\Columns\LinkColumn;
use ReflectionFunctionAbstract;

class NewsTable extends DataTableComponent
{
    use LivewireAlert;

    protected $model = News::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
    }

    public function bulkActions(): array
    {
        return [
            'deleteSelected' => 'Delete',
        ];
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable(),
            Column::make("Judul", "title")
                ->sortable(),
            Column::make("Deskripsi", "description")
                ->sortable(),
            Column::make("Gambar", "image")
                ->format(
                    fn ($value, $row, Column $column) => '<img src="' . $value . '" width="100px"/>'
                )
                ->html(),
            Column::make("Created at", "created_at")
                ->sortable(),
            Column::make("Updated at", "updated_at")
                ->sortable(),
        ];
    }

    public function deleteSelected()
    {
        foreach ($this->getSelected() as $item) {
            News::find($item)->delete();
        }
        $this->alert('success', 'Data berhasil dihapus');
    }
}
