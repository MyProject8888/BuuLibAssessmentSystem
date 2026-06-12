@extends('Layouts.HeadLayout')
@section('content')
    <style>
        .bg-secondary {
            background-color: var(--color-secondary);
        }

        .text-blue {
            color: var(--color-third);
        }

        .bg-soft {
            background-color: var(--bg-soft);
        }

        input::-ms-reveal,
        input::-ms-clear {
            display: none;
        }
    </style>
    <div class="bg-secondary flex flex-col h-[calc(100vh-5rem)] md:flex-row">

        <div class="flex-1 flex flex-col justify-center md:grid md:grid-cols-2">
            <div class="relative hidden md:block ">
                <img src="{{ asset('asset/images/bg-login.png') }}" alt="Library Background"
                    class="absolute inset-0 w-full h-full object-cover opacity-60 mix-blend-multiply">

                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <img src="{{ asset('asset/images/RMlogo_buu_library2.png') }}" alt="BUU Logo"
                        class="h-24 w-auto drop-shadow-md">
                </div>
            </div>

            <div class="flex flex-col items-center justify-center p-8">
                <div class="md:hidden flex items-center justify-center mb-10">
                    <img src="{{ asset('asset/images/RMlogo_buu_library2.png') }}" alt="BUU Logo"
                        class="h-20 w-auto drop-shadow-md">
                </div>
                {{-- <div class="md:hidden flex items-center justify-center gap-6 py-10">
                    <h2 class="text-2xl font-bold uppercase tracking-wide">
                        ระบบจัดการแบบประเมิน
                    </h2>
                </div> --}}
                <div class="w-full max-w-md space-y-8">
                    <form class="space-y-6" action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="relative">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                                <svg class="text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-width="2"
                                        d="M7 17v1a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1a3 3 0 0 0-3-3h-4a3 3 0 0 0-3 3Zm8-9a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </div>
                            <input type="text" id="username" name="username"
                                class="bg-soft border border-gray-300 text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full ps-10 p-4 placeholder-gray-500"
                                placeholder="username" required>
                        </div>

                        <div class="relative">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                                <svg class="text-gray-500" width="24" height="24" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd"
                                        d="M8 10V7a4 4 0 1 1 8 0v3h1a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h1Zm2-3a2 2 0 1 1 4 0v3h-4V7Zm2 6a1 1 0 0 1 1 1v3a1 1 0 1 1-2 0v-3a1 1 0 0 1 1-1Z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input type="password" autocomplete="on" id="password" name="password"
                                class="bg-soft border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full ps-10 p-4 placeholder-gray-500"
                                placeholder="password" required>
                            <div class="absolute inset-y-0 end-0 flex items-center pe-3.5">
                                <button type="button" onclick="togglePassword()" class="cursor-pointer">
                                    <!-- open eye -->
                                    <svg id="open-eye" class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-width="2"
                                            d="M21 12c0 1.2-4.03 6-9 6s-9-4.8-9-6c0-1.2 4.03-6 9-6s9 4.8 9 6Z" />
                                        <path stroke="currentColor" stroke-width="2"
                                            d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>

                                    <!-- close eye -->
                                    <svg id="eye-close" class="w-6 h-6 text-gray-80 hidden" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                        viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M3.933 13.909A4.357 4.357 0 0 1 3 12c0-1 4-6 9-6m7.6 3.8A5.068 5.068 0 0 1 21 12c0 1-3 6-9 6-.314 0-.62-.014-.918-.04M5 19 19 5m-4 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                </button>

                            </div>
                        </div>
                        <!-- validation errors -->
                        @if ($errors->any())
                            <ul class="px-4 py-2 bg-red-100">
                                @foreach ($errors->all() as $error)
                                    <li class="my-2 text-red-500">{{ $error }}</li>
                                @endforeach
                            </ul>
                        @endif

                        @if (session('error'))
                            <div class="bg-red-100  px-4 py-2">
                                <div class="my-2 text-red-500">{{ session('error') }}</div>
                            </div>
                        @endif

                        <div class="flex justify-center">
                            <button type="submit"
                                class="text-blue bg-white hover:bg-gray-100 border border-blue-900 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-2xl text-base px-10 py-2.5 text-center shadow-sm w-40 cursor-pointer">
                                เข้าสู่ระบบ Click me
                            </button>
                        </div>

                        {{-- <div class="relative flex py-2 items-center">
                        <div class="grow border-t border-gray-200"></div>
                    </div> --}}

                        {{-- <a href="{{ route('auth.google.redirect') }}"
                    class="flex items-center justify-center w-full px-4 py-3 text-gray-700 transition-colors duration-200 transform bg-white border border-gray-300 rounded-lg hover:bg-gray-50 shadow-sm gap-2">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                        <path d="M23.5257 12.2857C23.5257 11.3143 23.4381 10.7333 23.1619 9.87619H12.2571V14.1619H18.781C18.619 15.5333 17.6571 17.3333 15.7524 18.6667L15.7445 18.7779L19.2312 21.4674L19.4731 21.4921C21.6248 19.5174 22.8667 16.6127 22.8667 12.9274L23.5257 12.2857Z" fill="#4285F4" />
                        <path d="M12.2571 24C15.4286 24 18.0857 22.9524 20.0381 21.1524L16.6095 18.4952C15.5524 19.2095 14.2 19.6286 12.2667 19.6286C9.17143 19.6286 6.55238 17.5524 5.60952 14.7333L5.50168 14.7423L1.87546 17.5302L1.8381 17.6381C3.78095 21.4952 7.7619 24.1524 12.2571 24Z" fill="#34A853" />
                        <path d="M5.60952 14.7333C5.12381 13.2762 5.12381 11.7238 5.60952 10.2667L5.60334 10.1471L1.92139 7.30606L1.8381 7.3619C0.666667 9.69524 0.666667 12.4571 1.8381 14.7905L5.60952 14.7333Z" fill="#FBBC05" />
                        <path d="M12.2571 5.37143C14.4762 5.37143 15.981 6.33333 16.8286 7.12381L20.1333 3.81905C18.0762 1.89524 15.419 1 12.2571 1C7.7619 1 3.78095 3.65714 1.8381 7.51429L5.60952 11.981C6.55238 9.1619 9.17143 7.08571 12.2571 7.08571V5.37143Z" fill="#EA4335" />
                    </svg>
                    Login with Google
                    </a> --}}
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById("password");
            const eyeOpen = document.getElementById("open-eye");
            const eyeClosed = document.getElementById("eye-close");

            if (input.type === "password") {
                input.type = "text";
                eyeOpen.classList.add("hidden");
                eyeClosed.classList.remove("hidden");
            } else {
                input.type = "password";
                eyeClosed.classList.add("hidden");
                eyeOpen.classList.remove("hidden");
            }
        }
    </script>
@endsection
