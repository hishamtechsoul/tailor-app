<x-guest-layout>
    <div class="w-full max-w-[310px] bg-white/10 backdrop-blur-[12px] border border-white/15 rounded-[18px] p-5.5 shadow-2xl flex flex-col relative">
        <h2 class="text-xl font-medium text-white text-center mb-4.5 tracking-wide">Login</h2>

        <!-- Session Status -->
        @if (session('status'))
            <div class="mb-3.5 text-[11px] font-medium text-emerald-200 bg-emerald-500/10 border border-emerald-500/20 px-3 py-1.5 rounded-lg">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="flex flex-col">
            @csrf

            <!-- Email Address -->
            <div class="relative mb-3">
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                       placeholder="Email ID" 
                       class="w-full bg-white/10 border border-white/15 rounded-full px-4 py-2 pr-10 text-white placeholder-white/50 focus:outline-none focus:ring-1.5 focus:ring-white/20 focus:border-white/20 text-[13px] transition-all duration-300 @error('email') border-rose-300 bg-rose-500/5 @enderror">
                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-white/70">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                    </svg>
                </div>
                @error('email')
                    <span class="text-rose-200 text-[10px] mt-1 block px-3.5">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="relative mb-4">
                <input id="password" type="password" name="password" required autocomplete="current-password" 
                       placeholder="Password" 
                       class="w-full bg-white/10 border border-white/15 rounded-full px-4 py-2 pr-10 text-white placeholder-white/50 focus:outline-none focus:ring-1.5 focus:ring-white/20 focus:border-white/20 text-[13px] transition-all duration-300 @error('password') border-rose-300 bg-rose-500/5 @enderror">
                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-white/70">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                </div>
                @error('password')
                    <span class="text-rose-200 text-[10px] mt-1 block px-3.5">{{ $message }}</span>
                @enderror
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between text-[10px] text-white/80 mb-4 px-1">
                <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                    <input id="remember_me" type="checkbox" name="remember" class="w-3 h-3 rounded border-white/30 bg-white/10 text-indigo-600 focus:ring-indigo-500 focus:ring-offset-0 transition duration-150 ease-in-out cursor-pointer">
                    <span class="ms-1.5 text-white/95">Remember me</span>
                </label>
                @if (Route::has('password.request'))
                    <a class="hover:underline hover:text-white transition-colors duration-200" href="{{ route('password.request') }}">
                        Forgot Password?
                    </a>
                @endif
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full bg-white hover:bg-white/95 text-[#42456e] font-semibold rounded-full py-2 transition-all duration-300 shadow-md hover:shadow-lg active:scale-[0.98] text-[13px] tracking-wide mb-4">
                Login
            </button>

            <!-- Register Link -->
            <div class="text-center text-[10px] text-white/70">
                Don't have an account? <a href="{{ route('register') }}" class="font-semibold text-white hover:underline transition-colors duration-200">Register</a>
            </div>
        </form>
    </div>
</x-guest-layout>
