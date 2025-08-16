<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class UploadBeritaPromo extends Component
{
    use WithFileUploads;
    public function render()
    {
        return view('livewire.upload-berita-promo-layout');
    }
}
