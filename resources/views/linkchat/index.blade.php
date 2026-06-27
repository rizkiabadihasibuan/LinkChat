<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkChat</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="flex h-screen">

    <!-- Sidebar -->
    <div class="w-96 bg-white border-r">

        <div class="p-5 border-b">
            <h1 class="text-2xl font-bold text-blue-600">
                🔗 LinkChat
            </h1>
        </div>

        <div class="p-4">
            <input
                type="text"
                placeholder="Search..."
                class="w-full rounded-xl border p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="space-y-1">

            <div class="flex items-center gap-3 p-4 hover:bg-gray-100 cursor-pointer">

                <img
                    src="https://ui-avatars.com/api/?name=Sultan"
                    class="w-12 h-12 rounded-full">

                <div>

                    <h2 class="font-semibold">
                        Sultan
                    </h2>

                    <p class="text-gray-500 text-sm">
                        Halo...
                    </p>

                </div>

            </div>

            <div class="flex items-center gap-3 p-4 hover:bg-gray-100 cursor-pointer">

                <img
                    src="https://ui-avatars.com/api/?name=Rizki"
                    class="w-12 h-12 rounded-full">

                <div>

                    <h2 class="font-semibold">
                        Rizki
                    </h2>

                    <p class="text-gray-500 text-sm">
                        Apa kabar?
                    </p>

                </div>

            </div>

        </div>

    </div>

    <!-- Chat Area -->

    <div class="flex-1 flex items-center justify-center bg-gray-50">

        <div class="text-center">

            <h1 class="text-5xl font-bold text-blue-600">
                LinkChat
            </h1>

            <p class="text-gray-500 mt-4">
                Connecting Conversations in Real Time
            </p>

        </div>

    </div>

</div>

</body>
</html><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkChat</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100">

<div class="flex h-screen">

    {{-- Sidebar --}}
    @include('linkchat.partials.sidebar')

    <div class="flex-1 flex flex-col">

        {{-- Header --}}
        @include('linkchat.partials.header')

        {{-- Chat Area --}}
        @include('linkchat.partials.chat-area')

        {{-- Input --}}
        @include('linkchat.partials.message-input')

    </div>

</div>

</body>
</html>