@extends('surat.mgr.surat-main')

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
            <form class=" flex flex-col w-full space-y-5" action="/approval/{{ $surat->slug }}" method="post">
                @method('put')
                @csrf
                <div class=" flex flex-col">
                    <label for="judul" class=" text-xl font-medium" required="">Judul Surat</label>
                    <input type="text" class=" rounded-md mt-2 cursor-not-allowed bg-slate-300"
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
                @if ($surat->status == 'canceled' or $surat->status == 'approved')
                    <div class=" flex flex-col">
                        <label for="jenis-surat" class=" text-xl font-medium">File Surat</label>
                        <a href="{{ asset('storage/' . $surat->filepdf) }}" class=" underline">{{ $surat->filename }}</a>
                    </div>
                @elseif ($surat->status == 'open')
                    <div class="flex items-baseline w-1/4 justify-between space-x-5">
                        <span>File Not Uploaded, Approval Denied</span>
                    </div>
                @else
                    <div class=" flex flex-col">
                        <label for="jenis-surat" class=" text-xl font-medium">File Surat</label>
                        <a href="{{ asset('storage/' . $surat->filepdf) }}" class=" underline">{{ $surat->filename }}</a>
                    </div>
                    <div class="flex items-baseline w-1/4 justify-between space-x-5">
                        <button class="px-6 py-2 mt-4 text-white bg-blue-600 rounded-lg hover:bg-blue-900" type="submit"
                            name="approveButton" value="approve">
                            Approve
                        </button>
                        <button class="px-6 py-2 mt-4 text-white bg-red-600 rounded-lg hover:bg-blue-900" type="submit"
                            name="cancelButton" value="cancel">
                            Cancel
                        </button>
                    </div>
                @endif

                <div>
                    <button class="px-6 py-2 mt-4 text-white bg-red-600 rounded-lg hover:bg-blue-900" type="button"
                        onclick="document.location.href = '/view-mgr'">
                        Back
                    </button>
                </div>
            </form>
        </div>

    </div>
@endsection
