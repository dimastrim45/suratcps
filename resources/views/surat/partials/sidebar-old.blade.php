<link href="{{ asset('css/app.css') }}" rel="stylesheet">

<div class="flex min-h-screen absolute overflow-hidden">
    <div class=" w-44" style="background-color: 354053">

        {{-- avatar --}}
        <div class="py-4 px-4 mt-10 relative items-center justify-center flex flex-col">
            <img src="images/avatar.jpg" alt="avatar" class=" w-36 h-36 rounded-full bg-orange-400 relative">
            <div class=" relative">
                <p class=" text-white text-xl font-bold mt-5">Sam Martin</p>
            </div>
        </div>

        {{-- Menu --}}
        <div class=" flex flex-col space-y-4 mt-10">
            <div class=" h-10 transition bg-gradient-to-r from-cyan-500 items-center pl-3 flex space-x-5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 relative" fill="none" viewBox="0 0 24 24"
                    stroke="white" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <a href="/view" class=" text-2xl relative text-white font-semibold tracking-widest">View</a>
            </div>
            <div class=" h-10 transition bg-gradient-to-r from-cyan-500 items-center pl-3 flex space-x-5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="white" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <a href="/add" class=" text-2xl relative text-white font-semibold tracking-widest">Tambah</a>
            </div>
            <div class=" h-10 transition bg-gradient-to-r from-cyan-500 items-center pl-3 flex space-x-5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="white" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                </svg>
                <a href="/queue" class=" text-2xl relative text-white font-semibold tracking-widest">Queue</a>
            </div>
        </div>

        {{-- document background image --}}
        <img src="images\document.png" alt="document"
            class=" absolute bottom-0 left-3 opacity-70 rotate-12 z-0 h-52 undraggable">

    </div>
</div>
<script src="{{ asset('js/flowbite.bundle.js') }}"></script>
