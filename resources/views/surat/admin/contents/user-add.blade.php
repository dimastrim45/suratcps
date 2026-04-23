@extends('surat.admin.surat-main')

@section('dashboard-body')
    <div class=" ml-48 mt-16">
        {{-- title --}}
        <h1 class=" text-4xl font-semibold text-black">Tambah User</h1>
        @if (session()->has('success'))
            <div role="alert">
                {{ session('success') }}
                <button type="button" class=" close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif


        {{-- input form --}}
        <div class=" mt-5 w-2/3">
            <main>
                <form class=" flex flex-col w-full space-y-5" action="/register" method="post">
                    @csrf
                    <div class=" flex flex-col">
                        <label for="name" class=" text-xl font-medium">Nama</label>
                        <input type="text" class=" rounded-md mt-2" id="name" name="name" required
                            value="{{ old('name') }}">
                        @error('name')
                            <div
                                class="bg-red-50 border border-red-500 text-red-900 placeholder-red-700 text-sm rounded-lg focus:ring-red-500 focus:border-red-500 p-2.5 dark:bg-red-100 dark:border-red-400">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class=" flex flex-col">
                        <label for="username" class=" text-xl font-medium">Username</label>
                        <input type="text" class=" rounded-md mt-2" name="username" id="username">
                        @error('username')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class=" flex flex-col">
                        <label for="email" class=" text-xl font-medium">Email</label>
                        <input type="email" class=" rounded-md mt-2" name="email" id="email">
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class=" flex flex-col">
                        <label for="password" class=" text-xl font-medium">Password</label>
                        <input type="password" class=" rounded-md mt-2" name="password" id="password">
                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class=" flex flex-col">
                        <label for="divisi_id" class=" text-xl font-medium">Divisi</label>
                        <Select class="rounded-md mt-2 w-1/3" id="divisi_id" required name="divisi_id">
                            @foreach ($divisis as $divisi)
                                <option value="{{ $divisi->id }}">{{ $divisi->divname }}</option>
                            @endforeach
                        </Select>
                    </div>
                    <div class=" flex flex-col">
                        <label for="isadmin" class=" text-xl font-medium">Is Admin</label>
                        <Select class="rounded-md mt-2 w-1/3" id="isadmin" required name="isadmin">
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </Select>
                    </div>
                    <div class=" flex flex-col">
                        <label for="ismgr" class=" text-xl font-medium">Is Mgr</label>
                        <Select class="rounded-md mt-2 w-1/3" id="ismgr" required name="ismgr">
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </Select>
                    </div>
                    <div class=" flex flex-col">
                        <label for="ismgmt" class=" text-xl font-medium">Is Mgmt</label>
                        <Select class="rounded-md mt-2 w-1/3" id="ismgmt" required name="ismgmt">
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </Select>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <button class="px-6 py-2 mt-4 text-white bg-blue-600 rounded-lg hover:bg-blue-900"
                            type="submit">Add</button>
                    </div>
                </form>
            </main>

        </div>

    </div>
@endsection()
