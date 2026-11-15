<?php

/*
 * Default content for the site. The dashboard saves edits to the settings
 * table; these values are used until a section has been saved once.
 */

return [

    // Sections of the public site that can be switched off while they are being prepared.
    'features' => [
        'journal' => (bool) env('JOURNAL_ENABLED', false),
    ],

    'site' => [
        'name' => 'Onyansani',
        'tagline' => 'Crafted in Ghana. Designed for the World.',
        'meta_description' => 'Onyansani designs creative, classic and high-quality bespoke, corporate, traditional and casual wear for individuals and organisations. Crafted in Accra, Ghana.',
        'logo_dark' => null,
        'logo_light' => null,
        'phone' => '+233 26 625 5725',
        'whatsapp' => '233266255725',
        'email' => 'contact@onyansani.com',
        'email_secondary' => 'suleman@onyansani.com',
        'announcement' => 'Call Us On',
        'address' => 'North Legon, Accra, Ghana',
        'map_url' => null,
        'facebook' => 'https://www.facebook.com/share/1CB7frKFBR/?mibextid=wwXIfr',
        'instagram' => 'https://www.instagram.com/onyansani',
        'x' => 'https://x.com/OnyansaniGlobal',
        'tiktok' => null,
    ],

    'home' => [
        'hero' => [
            'slides' => [
                [
                    'image' => 'images/brand/blue-tunic-lounge.jpg',
                    'focus' => 'left',
                    'title' => 'Crafted In Ghana. Designed For The World.',
                    'text' => 'Creative, classic and high-quality clothing for individuals and organisations. Bold cuts, honest fabrics and finishing you can feel.',
                ],
                [
                    'image' => 'images/brand/black-kaftan-lounge.jpg',
                    'focus' => 'far_left',
                    'title' => 'Heritage, Tailored For Today.',
                    'text' => 'Rich embroidery and clean lines, made to measure for the occasions you dress up for.',
                ],
                [
                    'image' => null,
                    'focus' => 'center',
                    'title' => 'Made To Measure. Made To Be Remembered.',
                    'text' => 'Every piece starts with your story and ends with a fit that feels like it was always yours.',
                ],
                [
                    'image' => null,
                    'focus' => 'center',
                    'title' => 'Bold Cuts For Every Stage.',
                    'text' => 'Runway-tested pieces, made to order for the moments you want to own.',
                ],
            ],
            'interval' => 6,
            'primary' => ['label' => 'Explore The Collection', 'url' => '/collections'],
            'secondary' => ['label' => 'Our Story', 'url' => '/about'],
        ],
        'edit' => [
            'eyebrow' => 'This Season’s Edit',
            'title' => 'Fewer Pieces. Stronger Statements.',
            'text' => 'A tight edit of bespoke, traditional, corporate and casual wear for the days you want to be noticed.',
            'button' => ['label' => 'See What We Make', 'url' => '/collections'],
            'caption' => 'Bespoke Collection',
            'image' => null,
        ],
        'statement' => [
            'title' => 'Designed To Express Identity, Confidence And Personal Style.',
            'image' => null,
        ],
        'lookbook' => [
            'eyebrow' => 'The Lookbook',
            'title' => 'Style In Motion',
            'text' => 'Tap a piece to see it in every colour and cloth. Everything is made to order.',
            'button' => ['label' => 'Explore All Collections', 'url' => '/collections'],
        ],
        'difference' => [
            'eyebrow' => 'The Onyansani Difference',
            'title' => 'Craftsmanship. Confidence. Character.',
            'text' => null,
            'items' => [
                ['icon' => 'palette', 'title' => 'Creative Workmanship', 'text' => 'Contemporary cuts with a Ghanaian heartbeat. Nothing off the rack.'],
                ['icon' => 'schedule', 'title' => 'Delivered On Time', 'text' => 'Your date is our deadline, for one outfit or five hundred.'],
                ['icon' => 'handshake', 'title' => 'Professional Service', 'text' => 'Clear timelines, honest advice and a team that answers.'],
                ['icon' => 'straighten', 'title' => 'Attention To Detail', 'text' => 'Measured, fitted and adjusted until it feels right. Then we finish it.'],
            ],
            'footer' => 'From a single statement piece to a whole institution in uniform, we make clothing for people and organisations in Ghana and beyond.',
            'button' => ['label' => 'Talk To Us', 'url' => '/contact'],
        ],
        'occasions' => [
            'eyebrow' => 'What We Create',
            'title' => 'Designed For Every Occasion',
            'text' => 'One-off commissions, boardroom-ready uniforms and heritage pieces for the moments that count.',
            'button' => ['label' => null, 'url' => null],
        ],
        'journal' => [
            'eyebrow' => 'From The Journal',
            'title' => 'Style. Substance. Stories.',
            'text' => 'Styling notes, behind-the-seams stories and the people who wear Onyansani.',
            'button' => ['label' => 'Read The Journal', 'url' => '/journal'],
        ],
        'testimonials' => [
            'eyebrow' => 'Kind Words',
            'title' => 'Trusted By Those Who Know Elegance',
            'text' => 'What our clients say after the final fitting.',
        ],
        'cta' => [
            'eyebrow' => 'Ready When You Are',
            'title' => 'Let’s Make Something Worth Wearing.',
            'text' => 'Sizing, fabrics, a corporate order or a one-of-one idea. Tell us, and we will take it from there.',
            'button' => ['label' => 'Start A Conversation', 'url' => '/contact'],
            'image' => null,
        ],
        'footer' => [
            'newsletter' => 'First Look At New Collections, Fittings And Stories From The Studio.',
        ],
    ],

    'about' => [
        'eyebrow' => 'About Onyansani',
        'title' => 'Crafted In Ghana. Designed For The World.',
        'intro' => 'Onyansani Enterprise is a registered Ghanaian fashion house designing creative, classic and high-quality clothing for individuals and organisations.',
        'story_title' => 'Fashion Is More Than Clothing',
        'story' => "It is how you show up. Identity, confidence and professionalism, worn. Every garment we make is built around that idea, with close attention to detail, careful workmanship and a client who leaves happy.\n\nFrom our studio in North Legon, Accra, we serve clients across Ghana and beyond, combining creativity with function to meet both personal and institutional needs.",
        'image' => null,
        'vision' => 'To become a global fashion brand that inspires pride and confidence.',
        'mission' => 'To create beautiful clothing that helps people feel comfortable, proud and confident, delivered with exceptional quality and professional service.',
        'values' => [
            ['icon' => 'palette', 'title' => 'Creativity'],
            ['icon' => 'workspace_premium', 'title' => 'Dedication To Excellence'],
            ['icon' => 'schedule', 'title' => 'Timely Delivery'],
            ['icon' => 'verified_user', 'title' => 'Trustworthiness'],
        ],
        'services' => [
            ['icon' => 'content_cut', 'title' => 'Bespoke Fashion Design', 'text' => 'One-of-one pieces designed and cut for you.'],
            ['icon' => 'business_center', 'title' => 'Corporate Wear', 'text' => 'Uniforms and suiting that carry your name with pride.'],
            ['icon' => 'diversity_3', 'title' => 'Traditional Wear', 'text' => 'Heritage styles for weddings, festivals and special days.'],
            ['icon' => 'checkroom', 'title' => 'Casual Wear', 'text' => 'Easy, well-made pieces for everyday life.'],
            ['icon' => 'forum', 'title' => 'Fashion Consultation', 'text' => 'Styling and wardrobe advice for people and brands.'],
            ['icon' => 'school', 'title' => 'Training & Mentorship', 'text' => 'Sharing the craft with the next generation of designers.'],
        ],
        'clients_title' => 'Dressing Teams And Institutions',
        'clients_text' => 'We produce professional garments in quantity, on schedule and to a consistent standard.',
        'clients' => [
            ['icon' => 'school', 'title' => 'Educational Institutions'],
            ['icon' => 'apartment', 'title' => 'Corporate Organisations'],
            ['icon' => 'account_balance', 'title' => 'Government Institutions'],
            ['icon' => 'celebration', 'title' => 'Event Organisers'],
        ],
        'future_title' => 'Taking Ghanaian Creativity Global',
        'future' => 'We are growing beyond Ghana through strategic partnerships and international fashion exhibitions, putting Ghanaian craft in front of the world.',
        'services_eyebrow' => 'What We Do',
        'services_title' => 'From First Sketch To Final Fitting',
        'testimonials_eyebrow' => 'Kind Words',
        'testimonials_title' => 'Trusted By Those Who Know Elegance',
        'future_eyebrow' => 'Looking Ahead',
    ],

    // Headings of the listing pages, and search engine details for every page.
    'pages' => [
        'home' => ['seo_title' => null, 'seo_description' => null, 'seo_image' => null],
        'about' => ['seo_title' => null, 'seo_description' => null, 'seo_image' => null],
        'collections' => [
            'eyebrow' => 'Collections',
            'title' => 'Designed For Every Occasion',
            'text' => 'Bespoke commissions, corporate wear, heritage pieces and everyday style. All made to order in Ghana.',
            'seo_title' => null,
            'seo_description' => 'Bespoke, corporate, traditional and casual wear by Onyansani, crafted in Ghana.',
            'seo_image' => null,
        ],
        'contact' => [
            'eyebrow' => 'Contact',
            'title' => 'Let’s Talk Style.',
            'text' => 'Sizing, fabrics, a corporate order or a bespoke idea. Call, WhatsApp or email us and we will get back to you.',
            'seo_title' => null,
            'seo_description' => 'Talk to Onyansani about bespoke pieces, corporate wear, sizing or styling.',
            'seo_image' => null,
        ],
        'journal' => [
            'eyebrow' => 'From The Journal',
            'title' => 'Style. Substance. Stories.',
            'text' => 'Styling notes, behind-the-seams stories and the people who wear Onyansani.',
            'seo_title' => null,
            'seo_description' => 'Interviews, styling guides and stories from Onyansani.',
            'seo_image' => null,
        ],
    ],

];
