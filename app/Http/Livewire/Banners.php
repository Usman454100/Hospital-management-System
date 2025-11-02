<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Campbanner;

class Banners extends Component
{
    public function render()
    {
        // Fetch all active banners
        $banners = Campbanner::where('is_active', 1)->get();

        return view('livewire.banners', [
            'banners' => $banners,
        ])->layout('admins.layouts.app');
    }
}
