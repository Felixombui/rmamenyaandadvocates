@php
    $origin = rtrim($firm['public_url'], '/');
    $logo = $origin.'/assets/logo-full.png';
    $orgId = $origin.'/#organization';
    $siteId = $origin.'/#website';
    $legalId = $origin.'/#legalservice';
    $graphs = [];

    $org = [
        '@type' => ['Organization', 'ProfessionalService'],
        '@id' => $orgId,
        'name' => $firm['legal_name'],
        'alternateName' => [$firm['short_name'], $firm['alternate_name']],
        'url' => $origin.'/',
        'logo' => ['@type' => 'ImageObject', 'url' => $logo],
        'image' => $logo,
        'telephone' => [$firm['phone_intl'], $firm['phone_office_intl']],
        'contactPoint' => [
            ['@type' => 'ContactPoint', 'telephone' => $firm['phone_intl'], 'contactType' => 'customer service', 'areaServed' => 'KE', 'availableLanguage' => ['en', 'sw']],
            ['@type' => 'ContactPoint', 'telephone' => $firm['phone_office_intl'], 'contactType' => 'customer service', 'areaServed' => 'KE', 'availableLanguage' => ['en', 'sw']],
        ],
        'foundingDate' => '2025',
        'slogan' => $firm['tagline'],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $firm['street'],
            'addressLocality' => $firm['locality'],
            'addressRegion' => $firm['region'],
            'addressCountry' => $firm['country'],
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => $firm['geo']['lat'],
            'longitude' => $firm['geo']['lng'],
        ],
        'areaServed' => [
            ['@type' => 'City', 'name' => 'Nairobi'],
            ['@type' => 'Country', 'name' => 'Kenya'],
        ],
        'sameAs' => ['https://wa.me/'.$firm['whatsapp']],
        'knowsAbout' => collect($services)->pluck('title')->values()->all(),
        'founder' => ['@id' => $origin.'/the-team/rodney-moindi-amenya#person'],
    ];

    $legal = [
        '@type' => 'LegalService',
        '@id' => $legalId,
        'name' => $firm['legal_name'],
        'alternateName' => $firm['alternate_name'],
        'description' => 'Founder-led Nairobi law firm: civil litigation, arbitration, employment and labour, commercial litigation, debt recovery and tax disputes.',
        'url' => $origin.'/',
        'image' => $logo,
        'telephone' => [$firm['phone_intl'], $firm['phone_office_intl']],
        'priceRange' => '$$',
        'currenciesAccepted' => 'KES',
        'paymentAccepted' => 'Cash, Bank Transfer, M-Pesa',
        'address' => $org['address'],
        'geo' => $org['geo'],
        'hasMap' => $firm['map_url'],
        'areaServed' => $org['areaServed'],
        'openingHoursSpecification' => [[
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday','Tuesday','Wednesday','Thursday','Friday'],
            'opens' => '08:00',
            'closes' => '17:00',
        ]],
        'founder' => ['@id' => $origin.'/the-team/rodney-moindi-amenya#person'],
        'employee' => collect($people)->map(fn ($p) => ['@id' => $origin.'/the-team/'.$p['slug'].'#person'])->values()->all(),
        'provider' => ['@id' => $orgId],
    ];

    $website = [
        '@type' => 'WebSite',
        '@id' => $siteId,
        'url' => $origin.'/',
        'name' => $firm['legal_name'],
        'inLanguage' => 'en-KE',
        'publisher' => ['@id' => $orgId],
        'potentialAction' => [
            '@type' => 'CommunicateAction',
            'target' => $origin.'/contact-us',
        ],
    ];

    if (in_array('organization', $schemas ?? [], true)) $graphs[] = $org;
    if (in_array('legal', $schemas ?? [], true)) $graphs[] = $legal;
    if (in_array('website', $schemas ?? [], true)) $graphs[] = $website;

    if (in_array('faq', $schemas ?? [], true)) {
        $graphs[] = [
            '@type' => 'FAQPage',
            '@id' => $canonical.'#faq',
            'mainEntity' => collect($faqs)->map(fn ($f) => [
                '@type' => 'Question',
                'name' => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ])->values()->all(),
        ];
    }

    if (in_array('breadcrumb', $schemas ?? [], true) && !empty($crumbs)) {
        $items = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $origin.'/']];
        foreach ($crumbs as $i => $crumb) {
            $entry = ['@type' => 'ListItem', 'position' => $i + 2, 'name' => $crumb[0]];
            if (!empty($crumb[1])) {
                $entry['item'] = $origin.parse_url($crumb[1], PHP_URL_PATH);
            } else {
                $entry['item'] = $canonical;
            }
            $items[] = $entry;
        }
        $graphs[] = ['@type' => 'BreadcrumbList', '@id' => $canonical.'#breadcrumb', 'itemListElement' => $items];
    }

    if (in_array('person', $schemas ?? [], true) && !empty($person)) {
        $graphs[] = [
            '@type' => $person['slug'] === 'rodney-moindi-amenya' ? ['Person', 'Attorney'] : 'Person',
            '@id' => $canonical.'#person',
            'name' => $person['name'],
            'jobTitle' => $person['role'],
            'description' => $person['excerpt'],
            'image' => $origin.'/'.$person['photo'],
            'url' => $canonical,
            'worksFor' => ['@id' => $orgId],
            'alumniOf' => $person['slug'] === 'rodney-moindi-amenya' ? [
                ['@type' => 'CollegeOrUniversity', 'name' => 'University of Embu'],
                ['@type' => 'EducationalOrganization', 'name' => 'Kenya School of Law'],
            ] : [['@type' => 'EducationalOrganization', 'name' => 'Centre for Intellectual Property and Information Technology Law (CIPIT)']],
        ];
    }

    if (in_array('people', $schemas ?? [], true)) {
        $graphs[] = [
            '@type' => 'ItemList',
            '@id' => $canonical.'#team',
            'name' => 'The Team',
            'itemListElement' => collect($people)->values()->map(fn ($p, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'url' => $origin.'/the-team/'.$p['slug'],
                'name' => $p['name'],
            ])->all(),
        ];
    }

    if (in_array('service', $schemas ?? [], true) && !empty($service)) {
        $graphs[] = [
            '@type' => 'Service',
            '@id' => $canonical.'#service',
            'name' => $service['title'],
            'description' => $service['lede'],
            'url' => $canonical,
            'provider' => ['@id' => $legalId],
            'areaServed' => ['@type' => 'Country', 'name' => 'Kenya'],
            'serviceType' => $service['title'],
        ];
    }

    if (in_array('contact', $schemas ?? [], true)) {
        $graphs[] = [
            '@type' => 'ContactPage',
            '@id' => $canonical.'#webpage',
            'url' => $canonical,
            'name' => 'Contact Us',
            'isPartOf' => ['@id' => $siteId],
            'about' => ['@id' => $legalId],
        ];
    }

    if (in_array('about', $schemas ?? [], true)) {
        $graphs[] = [
            '@type' => 'AboutPage',
            '@id' => $canonical.'#webpage',
            'url' => $canonical,
            'name' => 'About Us',
            'isPartOf' => ['@id' => $siteId],
            'about' => ['@id' => $orgId],
        ];
    }

    if (in_array('web_page', $schemas ?? [], true)) {
        $graphs[] = [
            '@type' => 'WebPage',
            '@id' => $canonical.'#webpage',
            'url' => $canonical,
            'name' => $title,
            'description' => $description,
            'isPartOf' => ['@id' => $siteId],
        ];
    }
@endphp
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => $graphs], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}</script>
