<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomeRedirectTest extends TestCase
{
    public function test_the_home_page_redirects_to_the_api_explorer(): void
    {
        $this->get('/')->assertRedirect('/docs/');
    }
}
