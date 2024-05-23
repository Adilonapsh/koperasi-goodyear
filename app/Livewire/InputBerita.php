<?php

namespace App\Livewire;

use App\Models\News;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Illuminate\Support\Str;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class InputBerita extends Component
{
    use WithFileUploads;
    use LivewireAlert;

    public $title, $description;
    public $image;

    public function store()
    {
        $this->validate([
            'image' => 'required|file|max:10240', // max 10MB
        ]);

        $path = $this->image->storeAs('news', Str::replace(" ", "_", $this->image->getClientOriginalName()), 'public-local');
        News::create([
            "title" => $this->title,
            "description" => $this->description,
            "image" => $path,
        ]);
        $this->alert("success", "Data Berhasil Disimpan !.");
        return redirect("berita");
    }

    public function render()
    {
        return view('livewire.input-berita');
    }
}
