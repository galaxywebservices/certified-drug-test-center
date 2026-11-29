<?php

namespace Tests\Feature;

use Tests\TestCase;

class CategoryShowTest extends TestCase
{
    public function test_category_dot_page_renders_html_description_without_escaping(): void
    {
        $response = $this->get('/category/dot');
        $response->assertStatus(200);

        // Should not see escaped HTML tags in the rendered page
        $response->assertDontSee('&lt;p style=', false);
        $response->assertDontSee('&lt;h2 style=', false);
        $response->assertDontSee('&lt;ul style=', false);
        $response->assertDontSee('&lt;li style=', false);

        // Should see unescaped HTML headings and content
        $response->assertSee('DOT Testing by Agency</h2>', false);
        $response->assertSee('DOT drug and alcohol testing nationwide', false);
    }
}
