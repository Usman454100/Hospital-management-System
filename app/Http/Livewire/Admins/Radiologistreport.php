<?php
namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\Radiologists;
use Carbon\Carbon;

class Radiologistreport extends Component
{
    public $fromdate, $todate;
    public $openprintmodal = false, $recentReport;
    public $reports = [];

    public function mount()
    {
        $this->fromdate = now()->format('Y-m-d');
        $this->todate = now()->format('Y-m-d');
    }

    public function printmodal($id)
    {
        $this->recentReport = Radiologists::find($id);
        $this->openprintmodal = true;
    }

    public function closeprintmodal()
    {
        $this->openprintmodal = false;
    }

    public function render()
    {
               $query = Radiologists::query();
 
        if ($this->fromdate && $this->todate) {
            $query->whereBetween('created_at', [
                Carbon::parse($this->fromdate)->startOfDay(),
                Carbon::parse($this->todate)->endOfDay(),
            ]);
        }

        $this->reports = $query->get();
        // $this->totalPriceamount = $this->reports->sum('price');
        return view('livewire.admins.radiologistreport')->layout('admins.layouts.app');
    }
}
