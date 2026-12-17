<?php

namespace App\Http\Controllers\Admin;

use App\Models\Amenity;
use App\Models\Hotel;
use Illuminate\Http\Request;

class AmenityController extends HotelChildController
{
    protected string $label = 'amenity';

    protected string $relation = 'amenities';

    protected string $folder = 'amenities';

    public function edit(Hotel $hotel, Amenity $amenity)
    {
        return $this->editChild($hotel, $amenity);
    }

    public function update(Request $request, Hotel $hotel, Amenity $amenity)
    {
        return $this->updateChild($request, $hotel, $amenity);
    }

    public function destroy(Hotel $hotel, Amenity $amenity)
    {
        return $this->destroyChild($hotel, $amenity);
    }
}
