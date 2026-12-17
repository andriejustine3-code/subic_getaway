<?php

namespace App\Http\Controllers\Admin;

use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends HotelChildController
{
    protected string $label = 'room';

    protected string $relation = 'rooms';

    protected string $folder = 'rooms';

    protected string $nameField = 'name';

    protected bool $hasPrice = true;

    public function edit(Hotel $hotel, Room $room)
    {
        return $this->editChild($hotel, $room);
    }

    public function update(Request $request, Hotel $hotel, Room $room)
    {
        return $this->updateChild($request, $hotel, $room);
    }

    public function destroy(Hotel $hotel, Room $room)
    {
        return $this->destroyChild($hotel, $room);
    }

    protected function rules(): array
    {
        return [
            ...parent::rules(),
            'price' => ['required', 'numeric', 'min:0', 'max:9999999'],
        ];
    }
}
