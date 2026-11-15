@php
    $site = \App\Models\Setting::group('site');
    $whatsapp = $site['whatsapp'] ? 'https://wa.me/'.preg_replace('/\D/', '', $site['whatsapp']) : null;
    $hasSocials = $site['facebook'] || $site['instagram'] || $site['x'] || $site['tiktok'];
@endphp

<x-layouts.site title="Contact" description="Talk to Onyansani about bespoke pieces, corporate wear, sizing or styling.">
    <x-site.page-header eyebrow="Contact" title="Let’s Talk Style."
        text="Sizing, fabrics, a corporate order or a bespoke idea. Call, WhatsApp or email us and we will get back to you." />

    <section class="wrap grid gap-6 py-16 sm:grid-cols-2 sm:py-24 lg:grid-cols-3">
        @if ($site['phone'] || $whatsapp)
            <div class="flex flex-col bg-white p-8 sm:p-10">
                <x-site.icon name="call" class="text-3xl text-ecru-deep" />
                <h2 class="mt-5 text-2xl">Call Us</h2>
                @if ($site['phone'])
                    <p class="mt-2"><a href="tel:{{ preg_replace('/[^\d+]/', '', $site['phone']) }}" class="text-lg text-ink hover:underline">{{ $site['phone'] }}</a></p>
                @endif
                @if ($whatsapp)
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn-dark mt-8 self-start"><x-site.icon name="chat" class="text-xl" /> Chat on WhatsApp</a>
                @endif
            </div>
        @endif

        @if ($site['email'])
            <div class="flex flex-col bg-white p-8 sm:p-10">
                <x-site.icon name="mail" class="text-3xl text-ecru-deep" />
                <h2 class="mt-5 text-2xl">Email</h2>
                <p class="mt-2 break-all"><a href="mailto:{{ $site['email'] }}" class="text-lg text-ink hover:underline">{{ $site['email'] }}</a></p>
                @if ($site['email_secondary'] ?? null)
                    <p class="mt-1 break-all"><a href="mailto:{{ $site['email_secondary'] }}" class="text-lg text-ink hover:underline">{{ $site['email_secondary'] }}</a></p>
                @endif
            </div>
        @endif

        @if ($site['address'] || $hasSocials)
            <div class="flex flex-col bg-white p-8 sm:p-10">
                <x-site.icon name="location_on" class="text-3xl text-ecru-deep" />
                @if ($site['address'])
                    <h2 class="mt-5 text-2xl">Visit</h2>
                    <p class="mt-2 whitespace-pre-line">{{ $site['address'] }}</p>
                    @if ($site['map_url'])
                        <a href="{{ $site['map_url'] }}" target="_blank" rel="noopener" class="mt-2 inline-flex items-center gap-1 text-sm font-medium text-ink">Get directions <x-site.icon name="north_east" class="text-lg" /></a>
                    @endif
                @endif
                @if ($hasSocials)
                    <h2 @class(['text-2xl', 'mt-8' => $site['address'], 'mt-5' => ! $site['address']])>Follow</h2>
                    <x-site.socials :site="$site" tone="dark" class="mt-3" />
                @endif
            </div>
        @endif
    </section>

    @if ($faqs->isNotEmpty())
        <section class="bg-platinum py-20 sm:py-28">
            <div class="wrap grid gap-12 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <p class="eyebrow">FAQs</p>
                    <h2 class="title-lg mt-3">Questions, Answered.</h2>
                </div>
                <div class="divide-y divide-white lg:col-span-8">
                    @foreach ($faqs as $faq)
                        <details class="group py-6" @if ($loop->first) open @endif>
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-6 font-serif text-xl font-semibold text-ink sm:text-2xl [&::-webkit-details-marker]:hidden">
                                {{ $faq->question }}
                                <x-site.icon name="expand_more" class="text-2xl transition-transform group-open:rotate-180" />
                            </summary>
                            <p class="mt-4 max-w-2xl leading-relaxed whitespace-pre-line">{{ $faq->answer }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.site>
