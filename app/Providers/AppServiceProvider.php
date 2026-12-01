<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Shared data for the redesigned public pages (resources/views/site/*).
        // Built once per request, then handed to every site view and partial.
        View::composer('site.*', function ($view) {
            static $data = null;
            if ($data === null) {
                $data = self::siteData();
            }
            $view->with($data);
        });
    }

    /**
     * Settings are looked up by name, not by row position: row order differs between databases.
     */
    protected static function siteData(): array
    {
        try {
            $cfg      = DB::table('settings')->pluck('value', 'name');
            $services = DB::table('our_services')->where('status', 1)->get();
        } catch (\Throwable $e) {
            $cfg = collect();
            $services = collect();
        }

        $sv = function (...$names) use ($cfg) {
            foreach ($names as $n) {
                $v = trim((string) ($cfg[$n] ?? ''));
                if ($v !== '') {
                    return $v;
                }
            }
            return '';
        };
        $toUrl = fn($p) => Str::startsWith($p, ['http://', 'https://']) ? $p : url('/') . '/' . ltrim($p, '/');
        $phone = $sv('mobile', 'phone');

        return [
            // Change this one line when the new homepage moves to "/".
            'homeUrl'      => url('/new-home'),
            'siteName'     => $sv('title', 'logo') ?: 'ShammTech',
            'logo'         => $toUrl($sv('logopath') ?: 'front_assets/images/logo/logo_new.png'),
            'favicon'      => $sv('favicon') ? $toUrl($sv('favicon')) : url('/favicon.ico'),
            'phone'        => $phone,
            'tel'          => preg_replace('/[^0-9+]/', '', $phone),
            'email'        => $sv('email'),
            'address'      => $sv('address'),
            'openTime'     => $sv('opentime'),
            'stats'        => array_filter([
                'Projects delivered'  => $sv('total_project'),
                'Years of experience' => $sv('total_exp'),
                'Happy clients'       => $sv('total_clients'),
            ], fn($v) => is_numeric($v) && $v > 0),
            'socials'      => array_filter([
                'Facebook'  => $sv('facebook'),
                'Instagram' => $sv('instagram'),
                'X'         => $sv('twitter'),
                'YouTube'   => $sv('youtube'),
            ], fn($v) => Str::startsWith($v, ['http://', 'https://'])),
            'navServices'  => $services,
            'serviceUrl'   => fn($s) => url('/') . '/' . str_replace(' ', '-', $s->slug),
            // Plain-text excerpt. Also removes literal "\n" sequences that some stored descriptions contain.
            'clean'        => fn($html, $n = 160) => Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(str_replace(['\r\n', '\n', '\r'], ' ', (string) $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8'))), $n),
            // Admin-editor HTML, cleaned of literal "\n" sequences (output with {!! !!})
            'rich'         => fn($html) => str_replace(['\r\n', '\n', '\r'], "\n", (string) $html),
            'initials'     => fn($name) => collect(preg_split('/\s+/', trim((string) $name)))->filter()->take(2)
                                    ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode(''),
            'ext'          => fn($u) => $u ? (preg_match('#^https?://#', $u) ? $u : 'https://' . ltrim($u, '/')) : '',
            'workUrl'      => fn($w) => route('portfolio.detail', Str::slug($w->title) . '-' . $w->id),
        ];
    }
}
