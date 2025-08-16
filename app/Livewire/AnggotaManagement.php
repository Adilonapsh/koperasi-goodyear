<?php

namespace App\Livewire;

use Exception;
use Illuminate\Support\Facades\Storage;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use ReflectionFunctionAbstract;

class AnggotaManagement extends Component
{
    use LivewireAlert;

    public $data = [
        "jumlah_anggota" => "",
        "tanggal" => "",
        "badan_penasehat" => "",
        "pengawas" => [
            "ketua" => "" ,
            "anggota" => "" ,
        ],
        "pengurus" => [
            "ketua" => "",
            "wakil_ketua" => "",
            "sekretaris" => "",
            "bendahara1" => "",
            "bendahara2" => "",
        ],
        "karyawan" => [
            "manager" => "",
            "pembukuan" => "",
            "admin_pembelian" => "",
            "kasir" => "",
            "penjualan" => "",
            "admin_kasir" => "",
            "admin_gudang_toko" => "",
        ]
    ];

    public function mount(){
        try{
            $data = json_decode(file_get_contents(storage_path('app/public/anggota_management.json')), true);
            $this->data = $data;
        }catch(Exception $e){
        }
    }

    public function render()
    {
        return view('livewire.anggota-management');
    }

    public function save(){
        try{
            Storage::put('public/anggota_management.json', json_encode($this->data));
            return $this->alert("success","Berhasil menyimpan data");
        }catch(Exception $e){
            return $this->alert("error","Gagal menyimpan data");
        }
    }
}
