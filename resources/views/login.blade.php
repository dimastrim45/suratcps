<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    {{-- CSS --}}
    <link href="/css/app.css" rel="stylesheet">
</head>

<body>
    <div class="flex flex-col relative items-center justify-center min-h-screen bg-sky-900">
        @if (session()->has('loginError'))
            <div role="alert">
                {{ session('loginError') }}
                <button type="button" class=" close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        <img src="images\Mailman.png" alt="mailman" class="absolute bottom-0 left-0 opacity-60 h-3/5 undraggable">
        <div class="relative mx-auto">
            <img src="images\LOGO-CPS-CATURPILAR.png" alt="Logo-cps" class=" object-scale-down h-16 undraggable">
        </div>
        <div class="relative px-8 py-6 mt-10 text-left bg-white shadow-lg rounded-3xl">
            <h3 class="text-2xl font-bold text-center">Login to your account</h3>
            <form action="/login" method="post">
                @csrf
                <div class="mt-4">
                    <div>
                        <label class="block" for="username">Username<label>
                                <input type="text" placeholder="username"
                                    class="w-full px-4 py-2 mt-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-blue-600 @error('username')
                                        is-invalid
                                    @enderror" name="username" id="username" autofocus required value="{{ old('username') }}">
                                @error('username')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                    </div>
                    <div class="mt-4">
                        <label class="block" for="password">Password<label>
                                <input type="password" placeholder="Password"
                                    class="w-full px-4 py-2 mt-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-blue-600" name="password" id="password" required>
                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                    </div>
                    <div class="flex items-baseline justify-between">
                        <button class="px-6 py-2 mt-4 text-white bg-blue-600 rounded-lg hover:bg-blue-900"
                            type="submit">Login</button>
                        <a href="#" class="text-sm text-blue-600 hover:underline">Forgot password?</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- JS --}}
    <script src="{{ asset('js/flowbite.bundle.js') }}"></script>
</body>

</html>
