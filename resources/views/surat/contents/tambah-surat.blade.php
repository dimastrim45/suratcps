@extends('surat.surat-main')

@section('dashboard-body')
    <div class=" ml-48 mt-3">
        {{-- title --}}
        <h1 class=" text-4xl font-semibold text-black">Buat Surat</h1>



        {{-- input form --}}
        <div class=" mt-5 w-2/3">
            <main>
                <form class=" flex flex-col w-full space-y-5" action="/add" method="post">
                    @csrf
                    <div class=" flex flex-col">
                        <label for="judul" class=" text-xl font-medium">Judul Surat</label>
                        <input type="text" class=" rounded-md mt-2" id="title" name="title" required>
                    </div>
                    <div class=" flex flex-col">
                        <label for="divisi" class=" text-xl font-medium">Divisi</label>
                        <input type="text" class="rounded-md mt-2 w-1/3 cursor-not-allowed bg-slate-300"
                            value="{{ $divisi->divname }}" id="divname" name="divname" readonly required>
                    </div>
                    <div class=" flex flex-col">
                        <label for="jenis-surat" class=" text-xl font-medium">Jenis Surat</label>
                        <Select class="rounded-md mt-2 w-1/3" id="jenis_surat" required name="jenis_surat">
                            @foreach ($jenissurat as $jenis)
                                <option value="{{ $jenis->id }}">{{ $jenis->kepanjangan }}</option>
                            @endforeach
                        </Select>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <button class="px-6 py-2 mt-4 text-white bg-blue-600 rounded-lg hover:bg-blue-900"
                            type="submit">Save</button>
                    </div>
                </form>
            </main>
        </div>

    </div>
@endsection
