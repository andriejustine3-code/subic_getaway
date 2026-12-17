<?php

namespace App\Http\Controllers\Admin;

use App\Models\Feature;
use App\Models\Hotel;
use Illuminate\Http\Request;

class FeatureController extends HotelChildController
{
    protected string $label = 'feature';

    protected string $relation = 'features';

    protected string $folder = 'features';

    public function edit(Hotel $hotel, Feature $feature)
    {
        return $this->editChild($hotel, $feature);
    }

    public function update(Request $request, Hotel $hotel, Feature $feature)
    {
        return $this->updateChild($request, $hotel, $feature);
    }

    public function destroy(Hotel $hotel, Feature $feature)
    {
        return $this->destroyChild($hotel, $feature);
    }
}
