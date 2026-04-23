<link href="{{ asset('css/app.css') }}" rel="stylesheet">

<nav class=" bg-teal-600 border-gray-200 sm:px-4 py-2.5 dark:bg-gray-800 ml-44">
    <div class=" container flex relative items-center justify-center ">
        <a href="{{ url()->previous() }}" class=" absolute left-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <a href="/" class="flex items-center">
            <img src="\images\LOGO-CPS-CATURPILAR.png" class="mr-3 h-6 sm:h-9" alt="cps Logo">
        </a>
        <form action="/logout" method="post">
            @csrf
            <button class="absolute right-2" type="submit">
                <svg xmlns="http://www.w3.org/2000/svg" class=" h-8 w-8" fill="none" viewBox="0 0 24 24"
                    stroke="white" stroke-width="2" style="transform: rotate(180deg)">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </button>
        </form>
    </div>
</nav>
<script src="{{ asset('js/flowbite.bundle.js') }}"></script>
