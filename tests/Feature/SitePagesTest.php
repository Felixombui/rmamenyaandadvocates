<?php

namespace Tests\Feature;

use Tests\TestCase;

class SitePagesTest extends TestCase
{
    public function test_core_pages_ok(): void
    {
        foreach (['/', '/about-us', '/the-team', '/our-services', '/contact-us', '/privacy-notice', '/terms-and-disclaimer'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_team_profiles_and_a_service_ok(): void
    {
        $this->get('/the-team/rodney-moindi-amenya')->assertOk()->assertSee('Rodney Moindi Amenya');
        $this->get('/the-team/lucy-gechemba-ombogo')->assertOk()->assertSee('Lucy Gechemba Ombogo');
        $this->get('/our-services/civil-litigation-and-dispute-resolution')->assertOk();
    }

    public function test_office_and_mobile_numbers_appear(): void
    {
        $this->get('/contact-us')
            ->assertOk()
            ->assertSee('0717 409 202')
            ->assertSee('0184 315 957');
    }

    public function test_legacy_html_urls_redirect(): void
    {
        $this->get('/about.html')->assertRedirect('/about-us');
        $this->get('/contact.html')->assertRedirect('/contact-us');
    }

    public function test_sitemap_and_robots(): void
    {
        $this->get('/sitemap.xml')->assertOk();
        $this->get('/robots.txt')->assertOk();
    }
}
