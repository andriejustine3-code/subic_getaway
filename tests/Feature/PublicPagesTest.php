<?php

namespace Tests\Feature;

use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    public function test_about_page_is_available(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertSee('About Subic Getaway')
            ->assertSee('Brief history');
    }

    public function test_attractions_page_is_available(): void
    {
        $this->get('/attractions')
            ->assertOk()
            ->assertSee('Attractions in Subic')
            ->assertSee('Zoobic Safari');
    }

    public function test_news_and_events_page_is_available(): void
    {
        $this->get('/news-events')
            ->assertOk()
            ->assertSee('News &amp; events', false)
            ->assertSee('Some events in Subic');
    }

    public function test_navigation_links_to_the_editorial_pages(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(route('about'), false)
            ->assertSee(route('attractions'), false)
            ->assertSee(route('news'), false);
    }

    public function test_shared_pagination_view_renders_multiple_pages(): void
    {
        $paginator = new LengthAwarePaginator(range(1, 25), 25, 10, 1, ['path' => '/hotels']);

        $html = $paginator->links('pagination.default')->render();

        $this->assertStringContainsString('page=2', $html);
        $this->assertStringContainsString('page=3', $html);
    }
}
