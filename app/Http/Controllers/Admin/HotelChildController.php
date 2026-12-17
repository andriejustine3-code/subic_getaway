<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Support\HandlesImages;
use Illuminate\Http\Request;

/**
 * Shared CRUD for records that belong to a hotel
 * (features, amenities, and rooms).
 */
abstract class HotelChildController extends Controller
{
    use HandlesImages;

    /** Lowercase singular label, e.g. "room". */
    protected string $label;

    /** Hotel relationship and route resource, e.g. "rooms". */
    protected string $relation;

    /** Folder under public/uploads. */
    protected string $folder;

    /** Field used as the display name. */
    protected string $nameField = 'title';

    /** Whether the record has a nightly price. */
    protected bool $hasPrice = false;

    public function index(Hotel $hotel)
    {
        return view('admin.children.index', [
            'hotel' => $hotel,
            'items' => $hotel->{$this->relation}()->paginate(10),
            'resource' => $this->resource(),
        ]);
    }

    public function create(Hotel $hotel)
    {
        return view('admin.children.create', [
            'hotel' => $hotel,
            'resource' => $this->resource(),
        ]);
    }

    public function store(Request $request, Hotel $hotel)
    {
        $validated = $request->validate($this->rules());
        $validated['image'] = $this->storeImage($request->file('image'), $this->folder);
        unset($validated['remove_image']);

        $item = $hotel->{$this->relation}()->create($validated);

        return $this->redirectToIndex(
            $hotel,
            ucfirst($this->label).' "'.$item->{$this->nameField}.'" was added.',
        );
    }

    protected function editChild(Hotel $hotel, $item)
    {
        $this->ensureBelongsToHotel($hotel, $item);

        return view('admin.children.edit', [
            'hotel' => $hotel,
            'item' => $item,
            'resource' => $this->resource(),
        ]);
    }

    protected function updateChild(Request $request, Hotel $hotel, $item)
    {
        $this->ensureBelongsToHotel($hotel, $item);

        $validated = $request->validate($this->rules());
        $validated['image'] = $this->updateImage(
            $request->file('image'),
            $item->image,
            $this->folder,
            $request->boolean('remove_image'),
        );
        unset($validated['remove_image']);

        $item->update($validated);

        return $this->redirectToIndex(
            $hotel,
            ucfirst($this->label).' "'.$item->{$this->nameField}.'" was updated.',
        );
    }

    protected function destroyChild(Hotel $hotel, $item)
    {
        $this->ensureBelongsToHotel($hotel, $item);

        $name = $item->{$this->nameField};
        $this->removeImage($item->image);
        $item->delete();

        return $this->redirectToIndex(
            $hotel,
            ucfirst($this->label).' "'.$name.'" was deleted.',
        );
    }

    protected function rules(): array
    {
        return [
            $this->nameField => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    private function resource(): array
    {
        return [
            'label' => $this->label,
            'relation' => $this->relation,
            'nameField' => $this->nameField,
            'hasPrice' => $this->hasPrice,
        ];
    }

    private function redirectToIndex(Hotel $hotel, string $message)
    {
        return redirect()
            ->route("admin.hotels.{$this->relation}.index", $hotel)
            ->with('success', $message);
    }

    private function ensureBelongsToHotel(Hotel $hotel, $item): void
    {
        abort_unless((int) $item->hotel_id === (int) $hotel->id, 404);
    }
}
