@props(['site'])

@php
    $newsletter = \App\Models\Setting::get('home.footer.newsletter');
@endphp

<footer class="bg-ink text-white/70">
    <div class="wrap flex flex-col items-center py-16 text-center sm:py-20">
        <img src="{{ \App\Support\Media::url($site['logo_light'], 'images/brand/logo-on-dark.png') }}" alt="{{ $site['name'] }}" class="h-9 w-auto sm:h-11" width="160" height="54" loading="lazy">

        @if ($newsletter)
            <p class="mt-8 max-w-2xl font-serif text-xl font-semibold text-white sm:text-2xl">{{ $newsletter }}</p>
        @endif

        <form method="POST" action="{{ route('newsletter.subscribe') }}" class="mt-8 flex w-full max-w-md flex-col gap-3 sm:flex-row" id="newsletter">
            @csrf
            <x-site.spam-guard />
            <label for="newsletter-email" class="sr-only">Email address</label>
            <input id="newsletter-email" type="email" name="email" required autocomplete="email" placeholder="Your email address"
                   class="w-full border border-white/50 bg-white/5 px-4 py-3 text-white placeholder:text-white/60 hover:border-white/80 focus:border-ecru focus:ring-1 focus:ring-ecru focus:outline-none">
            <button type="submit" class="btn shrink-0 bg-ecru text-ink hover:bg-white">Subscribe</button>
        </form>
        @if (session('newsletter'))
            <p class="mt-3 text-sm text-ecru" role="status">{{ session('newsletter') }}</p>
        @endif
        @foreach ($errors->newsletter->all() as $message)
            <p class="mt-3 text-sm text-red-300" role="alert">{{ $message }}</p>
        @endforeach

        <ul class="mt-12 flex flex-col items-center gap-x-8 gap-y-3 text-sm sm:flex-row sm:flex-wrap sm:justify-center">
            @if ($site['address'])
                <li class="flex items-center gap-2"><x-site.icon name="location_on" class="text-lg text-ecru" />{{ $site['address'] }}</li>
            @endif
            @if ($site['phone'])
                <li><a href="tel:{{ preg_replace('/[^\d+]/', '', $site['phone']) }}" class="flex items-center gap-2 hover:text-white"><x-site.icon name="call" class="text-lg text-ecru" />{{ $site['phone'] }}</a></li>
            @endif
            @if ($site['email'])
                <li><a href="mailto:{{ $site['email'] }}" class="flex items-center gap-2 hover:text-white"><x-site.icon name="mail" class="text-lg text-ecru" />{{ $site['email'] }}</a></li>
            @endif
        </ul>

        <x-site.socials :site="$site" class="mt-8" />
    </div>

    <div class="border-t border-white/10">
        <div class="wrap flex flex-col items-center justify-between gap-6 py-8 text-sm sm:flex-row">
            <p class="text-center sm:text-left">
                &copy; {{ $site['name'] }} {{ now()->year }}. All rights reserved.
                <span class="block sm:mt-1">Powered by <a href="https://iscriptsystems.com" target="_blank" rel="noopener" class="text-white underline decoration-white/40 underline-offset-4 hover:decoration-ecru">iScript Systems</a></span>
            </p>

            <ul class="flex flex-wrap justify-center gap-x-6 gap-y-2">
                <li><a href="{{ route('collections.index') }}" class="hover:text-white">Collections</a></li>
                @if (config('onyansani.features.journal'))
                    <li><a href="{{ route('journal.index') }}" class="hover:text-white">Journal</a></li>
                @endif
                <li><a href="{{ route('about') }}" class="hover:text-white">About</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-white">Contact</a></li>
            </ul>

        </div>
    </div>
</footer>
