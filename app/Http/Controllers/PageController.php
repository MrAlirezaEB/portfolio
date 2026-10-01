<?php

namespace App\Http\Controllers;

use App\Settings\AboutSettings;
use App\Settings\ContactSettings;
use App\Support\JsonLd;
use App\Support\Media;
use App\Support\Seo;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function about(AboutSettings $about): Response
    {
        return Inertia::render('About', [
            'about' => Media::resolve($about->toArray()),
            'seo' => Seo::make([
                'title' => $about->seo_title ?: 'About',
                'description' => $about->seo_description,
                'image' => $about->seo_image,
                'type' => 'profile',
                'json_ld' => [[
                    '@type' => ['AboutPage', 'ProfilePage'],
                    'url' => route('about'),
                    'name' => $about->seo_title ?: 'About',
                    'mainEntity' => JsonLd::personRef(),
                ]],
            ]),
        ]);
    }

    public function contact(ContactSettings $contact): Response
    {
        return Inertia::render('Contact', [
            'contact' => Media::resolve($contact->toArray()),
            'seo' => Seo::make([
                'title' => $contact->seo_title ?: 'Contact',
                'description' => $contact->seo_description ?: $contact->intro,
                'image' => $contact->seo_image,
                'json_ld' => [
                    ['@type' => 'ContactPage', 'url' => route('contact'), 'name' => $contact->seo_title ?: 'Contact', 'about' => JsonLd::personRef()],
                    [
                        '@type' => 'FAQPage',
                        'url' => route('contact'),
                        'mainEntity' => array_map(fn (array $faq) => [
                            '@type' => 'Question',
                            'name' => $faq['q'],
                            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
                        ], $contact->faqs),
                    ],
                ],
            ]),
        ]);
    }
}
