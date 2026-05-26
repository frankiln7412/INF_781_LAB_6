<x-guest-layout>
    @if (session('status'))
        <div class="mb-4 text-sm text-green-700">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('contact.store') }}">
        @csrf

        {{-- HONEYPOT: invisible para humanos, irresistible para bots --}}
        <div style="position:absolute; left:-9999px; top:-9999px;" aria-hidden="true">
            <label for="website">Sitio web</label>
            <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
        </div>

        <div>
            <x-input-label for="name" value="Nombre" />
            <x-text-input id="name" name="name" type="text" class="block mt-1 w-full" :value="old('name')" required />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" value="Correo" />
            <x-text-input id="email" name="email" type="email" class="block mt-1 w-full" :value="old('email')" required />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="message" value="Mensaje" />
            <textarea id="message" name="message" rows="5"
                      class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('message') }}</textarea>
            <x-input-error :messages="$errors->get('message')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="captcha" value="Código de verificación" />
            <div class="flex items-center gap-3 mt-1">
                <img src="{{ captcha_src('default') }}" id="cap-img" alt="captcha" class="border rounded" />
                <button type="button"
                        onclick="document.getElementById('cap-img').src='{{ captcha_src('default') }}?'+Math.random()"
                        class="text-sm text-indigo-600 underline">
                    Recargar
                </button>
            </div>
            <x-text-input id="captcha" name="captcha" type="text" class="block mt-2 w-full" required autocomplete="off" />
            <x-input-error :messages="$errors->get('captcha')" class="mt-2" />
        </div>

        <x-primary-button class="mt-4">Enviar</x-primary-button>
    </form>
</x-guest-layout>
