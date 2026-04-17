<x-guest-layout>
    <div class="text-center" style="margin-bottom: 3rem">
        <a href="">            
            <h1 style="font-size: 1.75rem">Halaman Register Website Beasiswa PPA</h1>
        </a>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Nim -->
        <div>
            <x-input-label for="nim" :value="__('Nim')" />
            <x-text-input id="nim" class="block mt-1 w-full" type="text" name="nim" :value="old('nim')" required
                autofocus autocomplete="nim" onkeypress="return hanyaAngka(event)" />
            <x-input-error :messages="$errors->get('nim')" class="mt-2" />
        </div>

        <!-- Name -->
        <div class="mt-4">
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required
                autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Major -->
        <div class="mt-4">
            <x-input-label for="major" :value="__('Major')" />
            {{--
            <x-dropdown id="major" class="block mt-1 w-full" type="text" name="major" :value="old('major')" required
                autofocus autocomplete="major" /> --}}
            <select class="block mt-1 w-full" :value="old('major')" required autofocus autocomplete="major" name="major"
                ...>
                <option value="informatics engineering">informatics engineering</option>
                <option value="mechanical engineering">mechanical engineering</option>
                <option value="electrical engineering">electrical engineering</option>
                <option value="civil engineering">civil engineering</option>
                <option value="culinary engineering">culinary engineering</option>
            </select>
            <x-input-error :messages="$errors->get('major')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required
                autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Is Admin -->
        <input name="is_admin" type="hidden" value="0">

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ml-4">
                {{ __('Register') }}
            </x-primary-button>

            {{-- <a href="/"
                class="ml-2 inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 focus:bg-gray-500 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Back
            </a> --}}
        </div>
    </form>
</x-guest-layout>

<script>
    function hanyaAngka(event) {
        let angka = (event.which) ? event.which : event.keyCode
        let inputValue = event.target.value;

        if (angka != 46 && angka > 31 && (angka < 48 || angka > 57)) {
            return false;
        }

        if (inputValue.length >= 11) {
            return false;
        }
        
        return true;
    }
</script>