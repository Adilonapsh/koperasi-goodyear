<?php

namespace App\Livewire;

use App\Models\FJKR;
use App\Models\FJKRDetail;
use Livewire\Component;
use Auth;

class DataTransaksiKonsumsiLayouts extends Component
{
    public $fjkrDetail = [];
    public $fromDate = "";
    public $untilDate = "";

    public function mount()
    {
        if (empty($this->fromDate)) {
            $this->fromDate = now()->startOfMonth()->toDateString();
        }
        if (empty($this->untilDate)) {
            $this->untilDate = now()->endOfMonth()->toDateString();
        }

        $this->fjkrDetail = FJKR::with([
            "fjkrDetail" => function ($query) {
                $query->with("fk_barang");
            }
        ])
            ->where("cc", Auth::user()->cc)
            ->whereBetween('tgl_fj', [$this->fromDate, $this->untilDate])
            ->get();
    }

    public function showData()
    {
        $this->fjkrDetail = FJKR::with([
            "fjkrDetail" => function ($query) {
                $query->with("fk_barang");
            }
        ])
            ->where("cc", Auth::user()->cc)
            ->whereBetween('tgl_fj', [$this->fromDate, $this->untilDate])
            ->get();
    }
    public function render()
    {
        return view('livewire.data-transaksi-konsumsi-layouts');
    }
}
