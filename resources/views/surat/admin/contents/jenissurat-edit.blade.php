@extends('surat.admin.surat-main')

@section('dashboard-body')
    <div class=" ml-48 mt-3">
        {{-- input form --}}
        <div class=" mt-5 w-2/3">
            <form class=" flex flex-col w-full space-y-5" action="/view-admin-jenissurat/detail/{{ $jenisSurat->jenis }}" method="post" enctype="multipart/form-data">
                @method('put')
                @csrf
                <div class=" flex flex-col">
                    <label for="jenis" class=" text-xl font-medium">Kode Jenis Surat</label>
                    <input type="text" class=" rounded-md mt-2" id="jenis" name="jenis" required
                        value="{{ $jenisSurat->jenis }}">
                    @error('jenis')
                        <div
                            class="bg-red-50 border border-red-500 text-red-900 placeholder-red-700 text-sm rounded-lg focus:ring-red-500 focus:border-red-500 p-2.5 dark:bg-red-100 dark:border-red-400">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class=" flex flex-col">
                    <label for="kepanjangan" class=" text-xl font-medium">Keterangan</label>
                    <input type="text" class=" rounded-md mt-2" name="kepanjangan" id="kepanjangan" value="{{ $jenisSurat->kepanjangan }}">
                    @error('kepanjangan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class=" flex flex-col">
                    <label for="sifat" class=" text-xl font-medium">Sifat</label>
                    <Select class="rounded-md mt-2 w-1/3" id="sifat" required name="sifat">
                        <option value="INT">INT</option>
                        <option value="EXT">EXT</option>
                    </Select>
                </div>
                <div class="flex items-baseline w-1/4 justify-between">
                    <button class="px-6 py-2 mt-4 text-white bg-blue-600 rounded-lg hover:bg-blue-900"
                        type="submit">Submit</button>
                    <button class="px-6 py-2 mt-4 text-white bg-red-600 rounded-lg hover:bg-blue-900" type="button"
                        onclick="document.location.href = '/view-admin-jenissurat'">
                        Cancel
                    </button>
                </div>
            </form>
        </div>

    </div>
@endsection
