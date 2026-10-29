@php
    $site = \App\Models\Setting::group('site');
    $whatsapp = $site['whatsapp'] ? 'https://wa.me/'.preg_replace('/\D/', '', $site['whatsapp']) : null;
@endphp

<x-layouts.site title="Contact" description="Talk to Onyansani about bespoke pieces, corporate wear, sizing or styling.">
    <x-site.page-header eyebrow="Contact" title="Let’s Talk Style."
        text="Sizing, fabrics, a corporate order or a bespoke idea. Send a message and we will get back to you." />

    <section class="wrap grid gap-12 py-16 sm:py-24 lg:grid-cols-12 lg:gap-16">
        <aside class="space-y-8 lg:col-span-4">
            @if ($site['phone'])
                <div>
                    <h2 class="text-2xl">Call or WhatsApp</h2>
                    <p class="mt-2"><a href="tel:{{ preg_replace('/[^\d+]/', '', $site['phone']) }}" class="text-ink hover:underline">{{ $site['phone'] }}</a></p>
                    @if ($whatsapp)
                        <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn-dark mt-4"><x-site.icon name="chat" class="text-xl" /> Chat on WhatsApp</a>
                    @endif
                </div>
            @endif
            @if ($site['email'])
                <div>
                    <h2 class="text-2xl">Email</h2>
                    <p class="mt-2"><a href="mailto:{{ $site['email'] }}" class="text-ink hover:underline">{{ $site['email'] }}</a></p>
                </div>
            @endif
            @if ($site['facebook'] || $site['instagram'] || $site['x'] || $site['tiktok'])
                <div>
                    <h2 class="text-2xl">Follow</h2>
                    <x-site.socials :site="$site" tone="dark" class="mt-3" />
                </div>
            @endif
            @if ($site['address'])
                <div>
                    <h2 class="text-2xl">Visit</h2>
                    <p class="mt-2 whitespace-pre-line">{{ $site['address'] }}</p>
                    @if ($site['map_url'])
                        <a href="{{ $site['map_url'] }}" target="_blank" rel="noopener" class="mt-2 inline-flex items-center gap-1 text-sm font-medium text-ink">Get directions <x-site.icon name="north_east" class="text-lg" /></a>
                    @endif
                </div>
            @endif
        </aside>

        <div class="bg-white p-6 sm:p-10 lg:col-span-8" id="enquiry">
            @if (session('status'))
                <div class="mb-8 flex gap-3 border-l-2 border-ecru bg-cultured p-4 text-ink" role="status">
                    <x-site.icon name="check_circle" class="text-2xl text-ecru-deep" />
                    <p>{{ session('status') }}</p>
                </div>
            @endif
            @error('form')
                <div class="mb-8 border-l-2 border-signal bg-red-50 p-4 text-ink" role="alert">{{ $message }}</div>
            @enderror

            <h2 class="title-md">{{ $product ? 'Enquire about '.$product->name : 'Tell us what you have in mind' }}</h2>

            <form method="POST" action="{{ route('contact.send') }}" class="mt-8 grid gap-5 sm:grid-cols-2" novalidate>
                @csrf
                <x-site.spam-guard />
                @if ($product)
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                @endif

                @foreach ([
                    ['name', 'Full name', 'text', 'name', true],
                    ['email', 'Email', 'email', 'email', true],
                    ['phone', 'Phone (optional)', 'tel', 'tel', false],
                    ['subject', 'Subject (optional)', 'text', 'off', false],
                ] as [$field, $label, $type, $autocomplete, $required])
                    <div>
                        <label for="{{ $field }}" class="mb-1.5 block text-sm font-medium text-ink">{{ $label }}</label>
                        <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}" value="{{ old($field, $field === 'subject' && $product ? $product->name : null) }}"
                               @if ($required) required @endif @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror
                               @class(['field', '!border-signal' => $errors->has($field)])>
                        @error($field) <p id="{{ $field }}-error" class="mt-1.5 text-sm text-signal">{{ $message }}</p> @enderror
                    </div>
                @endforeach

                <div class="sm:col-span-2">
                    <label for="message" class="mb-1.5 block text-sm font-medium text-ink">Message</label>
                    <textarea id="message" name="message" rows="6" required @error('message') aria-invalid="true" aria-describedby="message-error" @enderror
                              @class(['field', '!border-signal' => $errors->has('message')])>{{ old('message') }}</textarea>
                    @error('message') <p id="message-error" class="mt-1.5 text-sm text-signal">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <button type="submit" class="btn-dark w-full sm:w-auto">Send message</button>
                </div>
            </form>
        </div>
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
