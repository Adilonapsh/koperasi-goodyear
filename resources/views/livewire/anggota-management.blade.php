<div>
    <div class="border p-5 rounded-lg">
        <h1 class="text-2xl mb-5">Anggota & Management</h1>

        <form wire:submit="save">
            <div class="w-full">
                <div class="grid grid-cols-2 gap-2">
                    <div class="mb-2">
                        <label for="" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jumlah
                            Anggota</label>
                        <input wire:model="data.jumlah_anggota" type="number"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            required />
                    </div>
                    <div class="mb-2">
                        <label for=""
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal</label>
                        <input wire:model="data.tanggal" type="date"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            required />
                    </div>
                </div>
                <div class="mb-2">
                    <label for="" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Badan
                        Penasehat</label>
                    <textarea wire:model="data.badan_penasehat" id="" cols="10" rows="3"
                        class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"></textarea>
                    <small>Pisahkan dengan koma (,)</small>
                </div>
                {{-- Pengawas --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 border p-5 mb-2 rounded-lg">
                    <p class="self-center text-2xl">Pengawas</p>
                    <div class="col-span-2">
                        <div class="mb-2">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Ketua</label>
                            <input wire:model="data.pengawas.ketua" type="text"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required />
                        </div>
                        <div class="mb-2">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Anggota</label>
                            <input wire:model="data.pengawas.anggota" type="text"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required />
                        </div>
                    </div>
                </div>
                {{-- Pengurus --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 border p-5 mb-2 rounded-lg">
                    <p class="self-center text-2xl">Pengurus</p>
                    <div class="col-span-2">
                        <div class="mb-2">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Ketua</label>
                            <input wire:model="data.pengurus.ketua" type="text"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required />
                        </div>
                        <div class="mb-2">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Wakil
                                Ketua</label>
                            <input wire:model="data.pengurus.wakil_ketua" type="text"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required />
                        </div>
                        <div class="mb-2">
                            <label
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Sekretaris</label>
                            <input wire:model="data.pengurus.sekretaris" type="text"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required />
                        </div>
                        <div class="mb-2">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Bendahara
                                I</label>
                            <input wire:model="data.pengurus.bendahara1" type="text"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required />
                        </div>
                        <div class="mb-2">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Bendahara
                                II</label>
                            <input wire:model="data.pengurus.bendahara2" type="text"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required />
                        </div>
                    </div>
                </div>

                {{-- Karyawan Kopkar Goodyear --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 border p-5 mb-2 rounded-lg">
                    <p class="self-center text-2xl">Karyawan Kopkar Goodyear</p>
                    <div class="col-span-2">
                        <div class="mb-2">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Manager</label>
                            <input wire:model="data.karyawan.manager" type="text"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required />
                        </div>
                        <div class="mb-2">
                            <label
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Pembukuan</label>
                            <input wire:model="data.karyawan.pembukuan" type="text"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required />
                        </div>
                        <div class="mb-2">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Admin &
                                Pembelian</label>
                            <input wire:model="data.karyawan.admin_pembelian" type="text"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required />
                        </div>
                        <div class="mb-2">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kasir</label>
                            <input wire:model="data.karyawan.kasir" type="text"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required />
                        </div>
                        <div class="mb-2">
                            <label
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Penjualan</label>
                            <input wire:model="data.karyawan.penjualan" type="text"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required />
                        </div>
                        <div class="mb-2">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Admin &
                                Kasir</label>
                            <input wire:model="data.karyawan.admin_kasir" type="text"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required />
                        </div>
                        <div class="mb-2">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Admin Gudang /
                                Toko</label>
                            <textarea wire:model="data.karyawan.admin_gudang_toko" name="" id="" cols="10" rows="3"
                                class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required></textarea>
                            <small>Pisahkan dengan koma (,)</small>
                        </div>
                    </div>
                </div>
            </div>
            <button type="submit"
                class="w-full lg:w-fit text-white bg-green-900 hover:bg-green-600 focus:outline-none focus:ring-4 focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 dark:bg-gray-800 dark:hover:bg-gray-700 dark:focus:ring-gray-700 dark:border-gray-700">Save</button>
        </form>

    </div>
</div>
