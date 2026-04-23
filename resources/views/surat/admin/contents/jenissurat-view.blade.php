@extends('surat.admin.surat-main')

@section('dashboard-body')
    <div class=" ml-48 mt-3">
        {{-- title --}}
        <h1 class=" text-4xl font-semibold text-black">View List Jenis Surat</h1>

        {{-- table contents --}}
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg w-11/12 mt-5">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr style="text-align: center">
                        <th scope="col" class="px-6 py-3">
                            Kode Jenis Surat
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Keterangan
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Sifat
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jenissurats as $jenisSurat)
                        <tr
                            class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <th scope="row"
                                class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap">
                                <a href="/view-admin-jenissurat/detail/{{ $jenisSurat->jenis }}">
                                    {{ $jenisSurat->jenis }}
                                </a>
                            </th>
                            <td class="px-6 py-4" style="text-align: center">
                                {{ $jenisSurat->kepanjangan }}
                            </td>
                            <td class="px-6 py-4" style="text-align: center">
                                {{ $jenisSurat->sifat }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
