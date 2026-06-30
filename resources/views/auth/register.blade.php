<x-guest-layout>
    <div class="w-full max-w-[310px] bg-white/10 backdrop-blur-[12px] border border-white/15 rounded-[18px] p-5 shadow-2xl flex flex-col relative my-2">
        <h2 class="text-xl font-medium text-white text-center mb-4 tracking-wide">Register</h2>

        <form method="POST" action="{{ route('register') }}" class="flex flex-col">
            @csrf

            <!-- Name -->
            <div class="relative mb-2">
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" 
                       placeholder="Full Name" 
                       class="w-full bg-white/10 border border-white/15 rounded-full px-4 py-2 pr-10 text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-white/30 focus:border-white/30 text-[13px] transition-all duration-300 @error('name') border-rose-300 bg-rose-500/5 @enderror">
                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-white/70">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </div>
                @error('name')
                    <span class="text-rose-200 text-[10px] mt-1 block px-3.5">{{ $message }}</span>
                @enderror
            </div>

            <!-- Email Address -->
            <div class="relative mb-2">
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" 
                       placeholder="Email ID" 
                       class="w-full bg-white/10 border border-white/15 rounded-full px-4 py-2 pr-10 text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-white/30 focus:border-white/30 text-[13px] transition-all duration-300 @error('email') border-rose-300 bg-rose-500/5 @enderror">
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
            <div class="relative mb-2">
                <input id="password" type="password" name="password" required autocomplete="new-password" 
                       placeholder="Password" 
                       class="w-full bg-white/10 border border-white/15 rounded-full px-4 py-2 pr-10 text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-white/30 focus:border-white/30 text-[13px] transition-all duration-300 @error('password') border-rose-300 bg-rose-500/5 @enderror">
                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-white/70">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                </div>
                @error('password')
                    <span class="text-rose-200 text-[10px] mt-1 block px-3.5">{{ $message }}</span>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="relative mb-4">
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" 
                       placeholder="Confirm Password" 
                       class="w-full bg-white/10 border border-white/15 rounded-full px-4 py-2 pr-10 text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-white/30 focus:border-white/30 text-[13px] transition-all duration-300 @error('password_confirmation') border-rose-300 bg-rose-500/5 @enderror">
                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-white/70">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                </div>
                @error('password_confirmation')
                    <span class="text-rose-200 text-[10px] mt-1 block px-3.5">{{ $message }}</span>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full bg-white hover:bg-white/95 text-[#42456e] font-semibold rounded-full py-2 transition-all duration-300 shadow-md hover:shadow-lg active:scale-[0.98] text-[13px] tracking-wide mb-4">
                Register
            </button>

            <!-- Login Link -->
            <div class="text-center text-[10px] text-white/70">
                Already registered? <a href="{{ route('login') }}" class="font-semibold text-white hover:underline transition-colors duration-200">Login</a>
            </div>
        </form>
    </div>
</x-guest-layout>
