<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class SiteController extends Controller
{
    public function home(): View
    {
        return $this->page('pages.home', [
            'title' => 'R.M. Amenya & Co. Advocates | Advocates in Westlands, Nairobi',
            'description' => 'R.M. Amenya & Company Advocates: a founder-led Nairobi law firm in Westlands. Civil litigation, arbitration, employment and labour, commercial litigation, debt recovery and tax disputes. Mon–Fri, 8am–5pm.',
            'keywords' => config('firm.keywords_base'),
            'og_type' => 'website',
            'canonical' => route('home'),
            'nav' => 'home',
            'crumbs' => [],
            'schemas' => ['organization', 'website', 'legal', 'faq'],
        ]);
    }

    public function about(): View
    {
        return $this->page('pages.about', [
            'title' => 'About Us | R.M. Amenya & Co. Advocates, Westlands, Nairobi',
            'description' => 'About R.M. Amenya & Company Advocates: a founder-led Nairobi law firm built on clear advice, confidentiality and care for every client.',
            'keywords' => 'about R.M. Amenya Advocates, founder-led law firm Nairobi, Rodney Amenya, Westlands advocates, Rooted in Africa and Beyond',
            'canonical' => route('about'),
            'nav' => 'about',
            'crumbs' => [['About Us']],
            'schemas' => ['organization', 'legal', 'about', 'breadcrumb'],
        ]);
    }

    public function team(): View
    {
        return $this->page('pages.team', [
            'title' => 'The Team | R.M. Amenya & Co. Advocates, Nairobi',
            'description' => 'Meet Rodney Moindi Amenya, Founding and Managing Partner, and Lucy Gechemba Ombogo, Legal Intern, at R.M. Amenya & Company Advocates in Westlands, Nairobi.',
            'keywords' => 'R.M. Amenya team, Rodney Moindi Amenya, Lucy Gechemba Ombogo, Nairobi advocates, law firm people',
            'canonical' => route('team'),
            'nav' => 'team',
            'crumbs' => [['The Team']],
            'schemas' => ['organization', 'legal', 'people', 'breadcrumb'],
        ]);
    }

    public function person(string $slug): View
    {
        $person = config("content.people.$slug");
        abort_unless($person, 404);

        return $this->page('pages.person', [
            'title' => $person['name'].' | '.$person['role'].' | R.M. Amenya & Co. Advocates',
            'description' => $person['excerpt'],
            'keywords' => $person['keywords'],
            'canonical' => route('person', $person['slug']),
            'og_image' => asset($person['photo']),
            'og_type' => 'profile',
            'nav' => 'team',
            'person' => $person,
            'crumbs' => [
                ['The Team', route('team')],
                [$person['name']],
            ],
            'schemas' => ['organization', 'person', 'breadcrumb'],
        ]);
    }

    public function services(): View
    {
        return $this->page('pages.services', [
            'title' => 'Our Services | R.M. Amenya & Co. Advocates, Nairobi',
            'description' => 'Civil litigation, arbitration, employment and labour, commercial litigation, debt recovery and tax disputes, banking disputes, enforcement of judgments, tenancy and public interest matters from R.M. Amenya & Company Advocates in Westlands, Nairobi.',
            'keywords' => config('firm.keywords_base').', tenancy disputes Kenya, inquests Kenya, banking disputes Nairobi',
            'canonical' => route('services'),
            'nav' => 'services',
            'crumbs' => [['Our Services']],
            'schemas' => ['organization', 'legal', 'faq', 'breadcrumb'],
        ]);
    }

    public function service(string $slug): View
    {
        $service = config("content.services.$slug");
        abort_unless($service, 404);

        return $this->page('pages.service', [
            'title' => $service['title'].' | R.M. Amenya & Co. Advocates, Nairobi',
            'description' => $service['short'].' R.M. Amenya & Company Advocates, Westlands, Nairobi. Call 0717 409 202 or 0184 315 957.',
            'keywords' => $service['keywords'].', '.config('firm.keywords_base'),
            'canonical' => route('service', $service['slug']),
            'nav' => 'services',
            'service' => $service,
            'crumbs' => [
                ['Our Services', route('services')],
                [$service['title']],
            ],
            'schemas' => ['organization', 'legal', 'service', 'breadcrumb'],
        ]);
    }

    public function contact(Request $request): View
    {
        return $this->page('pages.contact', [
            'title' => 'Contact Us | R.M. Amenya & Co. Advocates, Westlands, Nairobi',
            'description' => 'Contact R.M. Amenya & Company Advocates in Westlands, Nairobi. Call or WhatsApp 0717 409 202, call 0184 315 957, Monday to Friday, 8am to 5pm, or send an enquiry.',
            'keywords' => 'contact R.M. Amenya Advocates, book consultation Nairobi, WhatsApp advocate Westlands, 0717 409 202, 0184315957, Divyam Office Suites',
            'canonical' => route('contact'),
            'nav' => 'contact',
            'topic' => $request->query('topic'),
            'crumbs' => [['Contact Us']],
            'schemas' => ['organization', 'legal', 'contact', 'breadcrumb'],
        ]);
    }

    public function privacy(): View
    {
        return $this->page('pages.privacy', [
            'title' => 'Privacy Notice | R.M. Amenya & Co. Advocates',
            'description' => 'How R.M. Amenya & Company Advocates handles personal data collected through this website, in line with Kenya’s Data Protection Act, 2019.',
            'keywords' => 'privacy notice, data protection Kenya, R.M. Amenya Advocates',
            'canonical' => route('privacy'),
            'nav' => '',
            'robots' => 'index, follow',
            'crumbs' => [['Privacy Notice']],
            'schemas' => ['organization', 'breadcrumb', 'web_page'],
        ]);
    }

    public function terms(): View
    {
        return $this->page('pages.terms', [
            'title' => 'Terms & Disclaimer | R.M. Amenya & Co. Advocates',
            'description' => 'Terms of use and legal disclaimer for the website of R.M. Amenya & Company Advocates, Westlands, Nairobi.',
            'keywords' => 'legal disclaimer, terms of use, advocate client relationship Kenya',
            'canonical' => route('terms'),
            'nav' => '',
            'crumbs' => [['Terms & Disclaimer']],
            'schemas' => ['organization', 'breadcrumb', 'web_page'],
        ]);
    }

    public function sitemap(): Response
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('about'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('team'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('services'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('contact'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('privacy'), 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['loc' => route('terms'), 'priority' => '0.3', 'changefreq' => 'yearly'],
        ];

        foreach (array_keys(config('content.people')) as $slug) {
            $urls[] = ['loc' => route('person', $slug), 'priority' => '0.8', 'changefreq' => 'monthly'];
        }
        foreach (array_keys(config('content.services')) as $slug) {
            $urls[] = ['loc' => route('service', $slug), 'priority' => '0.8', 'changefreq' => 'monthly'];
        }

        return response()
            ->view('seo.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $body = "User-agent: *\nAllow: /\n\nSitemap: ".route('sitemap')."\n";

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function manifest(): Response
    {
        $firm = config('firm');

        return response()->json([
            'name' => $firm['legal_name'],
            'short_name' => 'RMA Advocates',
            'description' => 'Founder-led Nairobi law firm in Westlands.',
            'start_url' => '/',
            'display' => 'standalone',
            'background_color' => '#ffffff',
            'theme_color' => '#0a2150',
            'icons' => [
                ['src' => asset('assets/favicon-192.png'), 'sizes' => '192x192', 'type' => 'image/png'],
            ],
        ], 200, ['Content-Type' => 'application/manifest+json']);
    }

    private function page(string $view, array $data): View
    {
        $defaults = [
            'og_type' => 'website',
            'og_image' => asset('assets/logo-full.png'),
            'robots' => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
            'schemas' => ['organization'],
        ];
        $merged = array_merge($defaults, $data);
        $merged['canonical'] = $this->seoUrl($merged['canonical']);
        $merged['og_image'] = $this->seoAsset($merged['og_image']);

        return view($view, $merged);
    }

    private function seoUrl(string $url): string
    {
        $path = parse_url($url, PHP_URL_PATH) ?: '/';
        $query = parse_url($url, PHP_URL_QUERY);

        return rtrim(config('firm.public_url'), '/').$path.($query ? '?'.$query : '');
    }

    private function seoAsset(string $url): string
    {
        $path = parse_url($url, PHP_URL_PATH) ?: $url;

        return rtrim(config('firm.public_url'), '/').'/'.ltrim($path, '/');
    }
}
