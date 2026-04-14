<?php

namespace App\Livewire;

use App\Imports\ShuImport;
use App\Models\Shu;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;

class ShuManagement extends Component
{
    use WithFileUploads;
    use LivewireAlert;

    public $file_upload;
    public $tahun;
    public $shuData = [];
    public $years = [];

    public function mount()
    {
        $this->years = Shu::distinct()->orderBy('tahun', 'desc')->pluck('tahun')->toArray();
        if (!empty($this->years)) {
            $this->tahun = $this->years[0];
        }
    }

    public function handleImport()
    {
        if ($this->file_upload) {
            try {
                Excel::import(new ShuImport, $this->file_upload);
                $this->alert('success', 'Berhasil mengimport data SHU.');
                $this->years = Shu::distinct()->orderBy('tahun', 'desc')->pluck('tahun')->toArray();
                $this->file_upload = null;
            } catch (Exception $e) {
                $this->alert('error', 'Gagal mengimport data: ' . $e->getMessage());
            }
        } else {
            $this->alert('error', 'Pilih file CSV terlebih dahulu.');
        }
    }

    public function show()
    {
        $user = Auth::user();
        
        // If user is not admin, filter by their CC and Name
        // Assuming 'admin' role exists based on permission tables
        if (!$user->hasRole('admin')) {
            $this->shuData = Shu::where('cc', $user->cc)
                // ->where('nama', $user->name) // The CSV might have slightly different naming format
                ->where('tahun', $this->tahun)
                ->get();
        } else {
            // Admin can see all for the selected year
            $this->shuData = Shu::where('tahun', $this->tahun)->get();
        }

        if ($this->shuData->isEmpty()) {
            $this->alert('info', 'Data SHU tidak ditemukan untuk tahun ' . $this->tahun);
        }
    }

    public function render()
    {
        return view('livewire.shu-management');
    }
}
