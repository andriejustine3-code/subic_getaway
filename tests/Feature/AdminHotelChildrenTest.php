<?php

namespace Tests\Feature;

use App\Models\Hotel;
use App\Models\User;
use Tests\TestCase;

class AdminHotelChildrenTest extends TestCase
{
    private function admin(): User
    {
        return User::where('email', 'admin@subicgetaway.com')->firstOrFail();
    }

    public function test_nested_pages_render_for_each_resource(): void
    {
        $hotel = Hotel::firstOrFail();
        $this->actingAs($this->admin());

        $pages = [];

        foreach (['features', 'amenities', 'rooms'] as $relation) {
            $pages[] = "/admin/hotels/{$hotel->id}/{$relation}";
            $pages[] = "/admin/hotels/{$hotel->id}/{$relation}/create";

            if ($item = $hotel->{$relation}()->first()) {
                $pages[] = "/admin/hotels/{$hotel->id}/{$relation}/{$item->id}/edit";
            }
        }

        foreach ($pages as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_feature_can_be_created_updated_and_deleted(): void
    {
        $hotel = Hotel::firstOrFail();
        $this->actingAs($this->admin());

        $this->post("/admin/hotels/{$hotel->id}/features", [
            'title' => 'Cleanup smoke feature',
            'description' => 'Temporary record used to verify the shared CRUD flow.',
        ])->assertRedirect("/admin/hotels/{$hotel->id}/features");

        $feature = $hotel->features()->where('title', 'Cleanup smoke feature')->firstOrFail();

        $this->put("/admin/hotels/{$hotel->id}/features/{$feature->id}", [
            'title' => 'Cleanup smoke feature updated',
            'description' => 'Temporary record used to verify the shared CRUD flow.',
        ])->assertRedirect("/admin/hotels/{$hotel->id}/features");

        $this->assertSame('Cleanup smoke feature updated', $feature->fresh()->title);

        $this->delete("/admin/hotels/{$hotel->id}/features/{$feature->id}")
            ->assertRedirect("/admin/hotels/{$hotel->id}/features");

        $this->assertDatabaseMissing('features', ['id' => $feature->id]);
    }
}
