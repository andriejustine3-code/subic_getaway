<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return $this->render('pages.about');
    }

    public function attractions(): View
    {
        return $this->render('pages.attractions');
    }

    public function newsEvents(): View
    {
        return $this->render('pages.news');
    }

    /**
     * Render an editorial page with the data the booking sidebar needs.
     */
    private function render(string $view): View
    {
        return view($view, [
            'allHotels' => Hotel::orderBy('name')->get(),
        ]);
    }
}
