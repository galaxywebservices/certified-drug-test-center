<?php

namespace Tests\Feature;

use Tests\TestCase;

class CityFeedbackFixesTest extends TestCase
{
    public function test_foley_city_page_has_no_aggregate_rating_and_valid_schema_and_accessibility(): void
    {
        $response = $this->get('/locations/alabama/foley');
        $response->assertStatus(200);

        $content = $response->getContent();

        // 1. AggregateRating stripped from global JSON-LD
        $this->assertStringNotContainsString('AggregateRating', $content);
        $this->assertStringNotContainsString('aggregateRating', $content);

        // 2. SearchAction target includes / before ?zip=
        $this->assertStringContainsString('/?zip={search_term_string}', $content);

        // 3. globalSearchTitle exists inside globalSearchModal
        $this->assertStringContainsString('id="globalSearchTitle"', $content);
    }

    public function test_hair_follicle_product_shows_3_to_5_business_days_turnaround(): void
    {
        $response = $this->get('/locations/alabama/foley');
        $response->assertStatus(200);

        $response->assertSee('5 Panel Hair Follicle Test');
        $response->assertSee('3-5 Business Days Lab MRO');
    }

    public function test_foley_nearby_cities_use_haversine_distance(): void
    {
        $response = $this->get('/locations/alabama/foley');
        $response->assertStatus(200);

        $content = $response->getContent();

        // Nearest cities to Foley, AL by Haversine distance
        $this->assertStringContainsString('Fairhope Drug Testing', $content);
        $this->assertStringContainsString('Daphne Drug Testing', $content);

        // Distant cities (140-350 miles away) should not be in the top 10 nearby list
        $this->assertStringNotContainsString('Birmingham Drug Testing', $content);
        $this->assertStringNotContainsString('Montgomery Drug Testing', $content);
        $this->assertStringNotContainsString('Tuscaloosa Drug Testing', $content);
        $this->assertStringNotContainsString('Madison Drug Testing', $content);
    }

    public function test_city_without_custom_content_renders_visible_faq_and_faqpage_schema(): void
    {
        $response = $this->get('/locations/alabama/foley');
        $response->assertStatus(200);

        $content = $response->getContent();

        $this->assertStringContainsString('Frequently Asked Questions About Drug Testing in Foley, AL', $content);
        $this->assertStringContainsString('Where can I get a drug test in Foley, AL?', $content);
        $this->assertStringContainsString('"@type": "FAQPage"', $content);
    }
}
