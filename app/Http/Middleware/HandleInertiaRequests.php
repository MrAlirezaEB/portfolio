<?php

namespace App\Http\Middleware;

use App\Settings\GeneralSettings;
use App\Support\Media;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'site' => fn () => self::site(),
        ];
    }

    /** Header/footer data for every page (also used by the error page). */
    public static function site(): array
    {
        $general = app(GeneralSettings::class);

        return [
            'name' => $general->site_name,
            'author_tagline' => $general->author_tagline,
            'email' => $general->email,
            'logo' => Media::url($general->logo) ?? (file_exists(public_path('images/logo.png')) ? asset('images/logo.png') : null),
            'avatar' => Media::url($general->avatar),
            'booking_status' => $general->booking_status,
            'booking_open' => $general->booking_open,
            'nav' => $general->nav,
            'cta' => ['label' => $general->cta_label, 'url' => $general->cta_url],
            'socials' => $general->socials,
            'footer_text' => $general->footer_text,
            'year' => now()->year,
        ];
    }
}
