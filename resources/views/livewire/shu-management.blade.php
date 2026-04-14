<div>
    @role('admin')
    <div class="mb-8 p-4 border rounded-lg bg-gray-50">
        <h3 class="text-lg font-medium mb-4">Import Data SHU</h3>
        <form wire:submit.prevent="handleImport" enctype="multipart/form-data">
            <div class="mb-4">
                <label class="block mb-2 text-sm font-medium text-gray-900" for="file_input">Pilih File CSV</label>
                <div class="flex items-center">
                    <input type="file" 
                           class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-white focus:outline-none" 
                           wire:model="file_upload">
                    @if ($file_upload)
                        <span class="ml-2 text-green-500"><i class="fa-solid fa-check-circle"></i></span>
                    @endif
                </div>
                <div wire:loading wire:target="file_upload" class="text-sm text-gray-500 mt-1">Uploading...</div>
                <p class="mt-1 text-xs text-gray-500">Format: CSV (Heading: cc, nama, shuaktif, bungarela, retbu, total, tahun)</p>
            </div>
            <button type="submit" 
                    class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition duration-150 ease-in-out disabled:opacity-50"
                    wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="handleImport">Import CSV</span>
                <span wire:loading wire:target="handleImport">Importing...</span>
            </button>
        </form>
    </div>
    @endrole

    <div class="mb-6">
        <h3 class="text-lg font-medium mb-4">Lihat Data SHU</h3>
        <div class="flex flex-wrap items-end gap-4">
            <div class="w-full md:w-48">
                <label for="tahun" class="block text-sm font-medium text-gray-700 mb-1">Pilih Tahun</label>
                <select id="tahun" wire:model="tahun" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
                    <option value="">-- Pilih Tahun --</option>
                    @foreach($years as $year)
                        <option value="{{ $year }}">{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            <button wire:click="show" 
                    class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition duration-150 ease-in-out">
                Show
            </button>
        </div>
    </div>

    @if(!empty($shuData))
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">CC</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">SHU Aktif</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Bunga Rela</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">RETBU</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider font-bold">Total</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Tahun</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($shuData as $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->cc }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->nama }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">Rp {{ number_format($item->shuaktif, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">Rp {{ number_format($item->bungarela, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">Rp {{ number_format($item->retbu, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900 font-bold">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-900">{{ $item->tahun }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
