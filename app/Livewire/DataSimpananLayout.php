<?php

namespace App\Livewire;

use App\Models\Simpanan;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DataSimpananLayout extends Component
{

    public
        $simpanan,
        $is_table_loaded = false;

    public $data = [
        "saldo_utama" => "",
        "januari" => "",
        "februari" => "",
        "maret" => "",
        "april" => "",
        "mei" => "",
        "juni" => "",
        "juli" => "",
        "agustus" => "",
        "september" => "",
        "oktober" => "",
        "november" => "",
        "desember" => "",
        "total_tahun_ini" => "",
        "total_saldo_awal_tahun_ini" => "",

        "simpanan_pokok" => "",
        "simpanan_wajib" => "",
        "simpanan_dana_sosial" => "",
        "simpanan_perumahan" => "",
        "simpanan_sukarela" => "",
        "total_simpanan" => "",
        "total_pengambilan" => "",
        "saldo_simpanan" => "",
    ];

    public $tbl_simpanan = [
        "Simpanan Wajib" => "wajib",
        "Simpanan Sukarela" => "rela",
        "Simpanan Perumahan" => "ykg",
        "Simpanan Dana Sosial" => "sosial",
        "Simpanan Pengambilan" => "ambil",
    ];

    public function loadData()
    {
        $simpanan = $this->simpanan;
        $tbl_simpanan = $this->tbl_simpanan;
        if (!$simpanan) {
            foreach ($this->data as $key => $value) {
                $data[$key] = "";
            }
            $this->is_table_loaded = false;
            return;
        }
        $this->data = Simpanan::with("member")->where("cc", Auth::user()->cc)->get()->map(function ($x) use ($tbl_simpanan, $simpanan) {
            if ($simpanan != "Total Simpanan") {
                $item["saldo_utama"] = $x["ytd_" . $tbl_simpanan[$simpanan]];
                $item["januari"] = $x["mtd_" . $tbl_simpanan[$simpanan] . "01"];
                $item["februari"] = $x["mtd_" . $tbl_simpanan[$simpanan] . "02"];
                $item["maret"] = $x["mtd_" . $tbl_simpanan[$simpanan] . "03"];
                $item["april"] = $x["mtd_" . $tbl_simpanan[$simpanan] . "04"];
                $item["mei"] = $x["mtd_" . $tbl_simpanan[$simpanan] . "05"];
                $item["juni"] = $x["mtd_" . $tbl_simpanan[$simpanan] . "06"];
                $item["juli"] = $x["mtd_" . $tbl_simpanan[$simpanan] . "07"];
                $item["agustus"] = $x["mtd_" . $tbl_simpanan[$simpanan] . "08"];
                $item["september"] = $x["mtd_" . $tbl_simpanan[$simpanan] . "09"];
                $item["oktober"] = $x["mtd_" . $tbl_simpanan[$simpanan] . "10"];
                $item["november"] = $x["mtd_" . $tbl_simpanan[$simpanan] . "11"];
                $item["desember"] = $x["mtd_" . $tbl_simpanan[$simpanan] . "12"];
                $item["updated_at"] = $x["updated_at"];

                $valuesToExclude = [-1];
                $filteredItem = array_diff($item, $valuesToExclude);

                $item["total_tahun_ini"] = array_sum([
                    $item["januari"],
                    $item["februari"],
                    $item["maret"],
                    $item["april"],
                    $item["mei"],
                    $item["juni"],
                    $item["juli"],
                    $item["agustus"],
                    $item["september"],
                    $item["oktober"],
                    $item["november"],
                    $item["desember"]
                ]);
                $item["total_saldo_awal_tahun_ini"] = array_sum($filteredItem);
                $item["total_pengambilan"] = array_sum([
                    $x["mtd_ambil01"],
                    $x["mtd_ambil02"],
                    $x["mtd_ambil03"],
                    $x["mtd_ambil04"],
                    $x["mtd_ambil05"],
                    $x["mtd_ambil06"],
                    $x["mtd_ambil07"],
                    $x["mtd_ambil08"],
                    $x["mtd_ambil09"],
                    $x["mtd_ambil10"],
                    $x["mtd_ambil11"],
                    $x["mtd_ambil12"],
                ]);
                $item["saldo_sukarela"] = $item["total_saldo_awal_tahun_ini"] - $item["total_pengambilan"];
            } else {
                $list_simpanan = [
                    "simpanan_wajib"      => "wajib",
                    "simpanan_dana_sosial" => "sosial",
                    "simpanan_perumahan"  => "ykg",
                    "simpanan_sukarela"   => "rela",
                ];
                foreach ($list_simpanan as $key => $kode) {
                    $total = 0;
                    for ($i = 1; $i <= 12; $i++) {
                        $bulan = str_pad($i, 2, '0', STR_PAD_LEFT);
                        $field = "mtd_" . $kode . $bulan;
                        $total += isset($x[$field]) ? $x[$field] : 0;
                    };
                    $item[$key] = $total + $x["ytd_" . $kode];
                }
                
                $item["total_pengambilan"] = array_sum([
                    $x["mtd_ambil01"],
                    $x["mtd_ambil02"],
                    $x["mtd_ambil03"],
                    $x["mtd_ambil04"],
                    $x["mtd_ambil05"],
                    $x["mtd_ambil06"],
                    $x["mtd_ambil07"],
                    $x["mtd_ambil08"],
                    $x["mtd_ambil09"],
                    $x["mtd_ambil10"],
                    $x["mtd_ambil11"],
                    $x["mtd_ambil12"],
                ]);

                $item["total_simpanan"] =
                    $item["simpanan_wajib"] +
                    $item["simpanan_dana_sosial"] +
                    $item["simpanan_perumahan"] +
                    $item["simpanan_sukarela"];

                // Saldo simpanan (total simpanan - pengambilan)
                $item["saldo_simpanan"] = $item["total_simpanan"] - $item["total_pengambilan"];
                
            }


            return $item;
        })->first();
        
        $this->is_table_loaded = true;
    }

    public function render()
    {
        return view('livewire.data-simpanan-layout');
    }
}
