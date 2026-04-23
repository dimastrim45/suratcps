<link href="{{ asset('css/app.css') }}" rel="stylesheet">

<div class="flex min-h-screen fixed overflow-hidden">
    <div class=" w-44" style="background-color: 354053">

        {{-- avatar --}}
        <div class="py-4 px-4 mt-10 relative items-center justify-center flex flex-col">
            {{-- <img src="\images\avatar.jpg" alt="avatar" class=" w-36 h-36 rounded-full bg-orange-400 relative"> --}}
            <svg xmlns="http://www.w3.org/2000/svg" class="w-36 h-36 rounded-full bg-white relative" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 32 32"><path fill="currentColor" d="M16 8a5 5 0 1 0 5 5a5 5 0 0 0-5-5Z"/><path fill="currentColor" d="M16 2a14 14 0 1 0 14 14A14.016 14.016 0 0 0 16 2Zm7.992 22.926A5.002 5.002 0 0 0 19 20h-6a5.002 5.002 0 0 0-4.992 4.926a12 12 0 1 1 15.985 0Z"/></svg>
            <div class=" relative">
                <p class=" text-white text-xl font-bold mt-5">{{ auth()->user()->name }}</p>
            </div>
        </div>

        {{-- Menu --}}
        <div class=" flex flex-col space-y-4 mt-10">
            <div
                class=" h-10 transition-all ease-in-out items-center pl-3 flex space-x-5 {{ $title === 'add-user' ? 'transition ease-in-out bg-gradient-to-r from-cyan-500 -translate-y-1 scale-110 duration-300' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="white" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                </svg>
                <a href="/add-admin-user" class="nav-link text-2xl relative text-white font-semibold tracking-widest">Tambah User</a>
            </div>
            <div
                class=" h-10  items-center pl-3 flex space-x-5 nav-link {{ $title === 'view-user' ? 'transition ease-in-out bg-gradient-to-r from-cyan-500 -translate-y-1 scale-110 duration-300' : '' }} ">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 relative" fill="none" viewBox="0 0 24 24"
                    stroke="white" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <a href="/view-admin-user" class=" text-2xl relative text-white font-semibold tracking-widest">Lihat User</a>
            </div>
            <div
                class=" h-10  items-center pl-3 flex space-x-5 nav-link {{ $title === 'jenis-surat' ? 'transition ease-in-out bg-gradient-to-r from-cyan-500 -translate-y-1 scale-110 duration-300' : '' }} ">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 relative" fill="none" viewBox="0 0 24 24"
                    stroke="white" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <a href="/view-admin-jenissurat" class=" text-2xl relative text-white font-semibold tracking-widest">Jenis Surat</a>
            </div>
            <div
                class=" h-10  items-center pl-3 flex space-x-5 nav-link {{ $title === 'add-jenis-surat' ? 'transition ease-in-out bg-gradient-to-r from-cyan-500 -translate-y-1 scale-110 duration-300' : '' }} ">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 relative" fill="none" viewBox="0 0 24 24"
                    stroke="white" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <a href="/add-admin-jenissurat" class=" text-2xl relative text-white font-semibold tracking-widest">Buat Jenis</a>
            </div>
        </div>

        {{-- document background image --}}
        <img src="\images\document.png" alt="document"
            class=" absolute bottom-0 left-3 opacity-70 rotate-12 z-0 h-52 undraggable">

    </div>
</div>
<script src="{{ asset('js/flowbite.bundle.js') }}"></script>
