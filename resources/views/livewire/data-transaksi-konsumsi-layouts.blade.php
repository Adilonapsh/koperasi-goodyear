<div>
    <div class="grid grid-cols-1 lg:grid-cols-1 gap-10">
        <div class="mb-5">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-2 mb-10">
                <div class="lg:mb-5">
                    <label for="bulan" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                        Dari Tanggal
                    </label>
                    <input id="bulan" type="date" id="fromDate" wire:model="fromDate"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" />
                </div>
                <div class="lg:mb-5">
                    <label for="bulan" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                        Sampai Tanggal
                    </label>
                    <input id="bulan" type="date" id="untilDate" wire:model="untilDate"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" />
                </div>
                <div class="self-end lg:mb-5 ">
                    <button
                        class="w-full lg:w-fit text-white bg-green-900 hover:bg-green-600 focus:outline-none focus:ring-4 focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 dark:bg-gray-800 dark:hover:bg-gray-700 dark:focus:ring-gray-700 dark:border-gray-700 "
                        wire:click="showData">
                        <div class="text-center" wire:loading wire:target="showData">
                            <div role="status mr-2">
                                <svg aria-hidden="true"
                                    class="inline w-4 h-4 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
                                    viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                                        fill="currentColor" />
                                    <path
                                        d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                                        fill="currentFill" />
                                </svg>
                                <span class="sr-only">Loading...</span>
                            </div>
                        </div>
                        Show
                    </button>
                </div>
            </div>
            <h5 class="text-2xl mb-2 bg-green-600 text-white py-5 text-center">Transaksi Belanja Kredit</h5>
            <div class="px-0 lg:px-5">
                <table class="w-full text-sm text-left rtl:text-right dark:text-gray-400">
                    @php
                        $subTotal = 0;
                        $grandTotal = 0;
                    @endphp
                    @foreach ($fjkrDetail as $fjkr)
                        @if (count($fjkr->fjkrDetail) !== 0)
                            <tr class="my-2">
                                <th class="bg-green-300 border border-green-400 py-3" colspan="3">{{ $fjkr->no_fj }}
                                    {{ $fjkr->tgl_fj }}</th>
                            </tr>
                            @foreach ($fjkr->fjkrDetail as $key => $detail)
                                <tr>
                                    <td class="px-4 border">
                                        {{ $detail->jumlah_barang }}
                                        {{ $detail->fk_barang ? $detail->fk_barang->satuan : 'PCS' }}
                                        {{ $detail->kode_barang }}
                                        {{ $detail->fk_barang ? $detail->fk_barang->nama_barang : $detail->kode_barang }}
                                    </td>
                                    <td class="text-end border">Rp. {{ number_format($detail->harga_barang) }}</td>
                                    <td class="text-end border">Rp.
                                        {{ number_format($detail->jumlah_barang * $detail->harga_barang) }}</td>
                                    @php
                                        $subTotal += $detail->jumlah_barang * $detail->harga_barang;
                                        $grandTotal += $detail->jumlah_barang * $detail->harga_barang;
                                    @endphp
                                </tr>
                            @endforeach
                        @endif
                    @endforeach
                    <tr class="font-bold ">
                        <td class="border bg-green-300 border-green-400 py-3">Sub Total</td>
                        <td class="text-end border bg-green-300 border-green-400" colspan="2">Rp.
                            {{ number_format($subTotal) }}</td>
                    </tr>
                    <tr class="font-bold ">
                        <td class="border bg-green-300 border-green-400 py-3">Grand Sub Total</td>
                        <td class="text-end border bg-green-300 border-green-400" colspan="2">Rp.
                            {{ number_format($grandTotal) }}</td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="mb-5">
            <h5 class="text-2xl mb-2 bg-green-600 text-white py-5 text-center">Angsuran PK</h5>
            <div class="px-5">
                <table class="w-full text-sm text-left rtl:text-right dark:text-gray-400">
                    <tr>
                        <td>Angsuran</td>
                        <td class="text-end">Rp. {{ number_format(Auth::user()->total_belanja) }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
