<x-guest-layout>
    <div class="text-center">
        <h1 class="text-2xl font-semibold mb-4">Welcome</h1>
        <p class="text-gray-600 mb-6">Choose an option to continue.</p>

        <div class="flex flex-col gap-3">
            <a href="{{ route('login') }}" class="inline-flex justify-center w-full px-5 py-3 border border-black bg-white text-black rounded-lg shadow-sm font-semibold text-base tracking-wide focus:outline-none focus:ring-2 focus:ring-black/40">
                Log in
            </a>
            <a href="{{ route('register') }}" class="inline-flex justify-center w-full px-5 py-3 border border-black bg-white text-black rounded-lg shadow-sm font-semibold text-base tracking-wide focus:outline-none focus:ring-2 focus:ring-black/40">
                Register
            </a>
        </div>
    </div>
</x-guest-layout>
