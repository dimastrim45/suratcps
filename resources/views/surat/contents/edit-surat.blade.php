@extends('surat.surat-main')

@section('dashboard-body')
    <div class=" ml-48 mt-3">
        {{-- title --}}
        <div class=" flex flex-row justify-between">
            <h1 class=" text-4xl font-semibold text-black">{{ $surat->kode_surat }}</h1>
            <div
                class="text-white bg-blue-600 rounded-lg items-center justify-center flex px-5 mr-5 {{ $surat->status === 'waiting approval' ? 'bg-yellow-400' : '' }} {{ $surat->status === 'approved' ? 'bg-green-500' : '' }} {{ $surat->status === 'canceled' ? 'bg-red-600' : '' }}">
                <p class=" relative text-lg">Status {{ $surat->status }}</p>
            </div>
        </div>

        {{-- input form --}}
        <div class=" mt-5 w-2/3">
            <form class=" flex flex-col w-full space-y-5" action="/edit/{{ $surat->slug }}" method="post"
                enctype="multipart/form-data">
                @method('put')
                @csrf
                <div class=" flex flex-col">
                    <label for="judul" class=" text-xl font-medium">Judul Surat</label>
                    <input type="text" class=" rounded-md mt-2" id="title" name="title" required
                        value="{{ $surat->title }}">
                </div>
                <div class=" flex flex-col">
                    <label for="divisi" class=" text-xl font-medium">Divisi</label>
                    <input type="text" class=" rounded-md mt-2 w-1/3 cursor-not-allowed bg-slate-300"
                        value="{{ $surat->user->divisi->divname }}" disabled>
                </div>
                <div class=" flex flex-col">
                    <label for="jenis-surat" class=" text-xl font-medium">Jenis Surat</label>
                    <input type="text" class=" rounded-md mt-2 w-1/3 cursor-not-allowed bg-slate-300"
                        value="{{ $surat->jenis_surat->jenis }}" disabled>
                </div>
                <div class=" flex flex-col">
                    <label for="jenis-surat" class=" text-xl font-medium">Upload File</label>
                    <input
                        class="block w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 cursor-pointer dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                        id="multiple_files" type="file" name="filepdf">
                </div>
                <div class="flex items-baseline w-1/4 justify-between">
                    <button class="px-6 py-2 mt-4 text-white bg-blue-600 rounded-lg hover:bg-blue-900"
                        type="submit">Submit</button>
                    <button class="px-6 py-2 mt-4 text-white bg-red-600 rounded-lg hover:bg-blue-900" type="button"
                        onclick="document.location.href = '/queue'">
                        Cancel
                    </button>
                </div>
            </form>
        </div>

    </div>
@endsection
