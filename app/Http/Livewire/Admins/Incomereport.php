<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\income;
use Carbon\Carbon;
class Incomereport extends Component
{
    public $fromdate = '';
    public $todate = '';
    public function mount()
    {
        $this->fromdate = Carbon::now()->format('Y-m-d');
        $this->todate = Carbon::now()->format('Y-m-d');
    }
    public function render()
    {
        $incomes = income::query();
        if ($this->fromdate && $this->todate) {
            $incomes->whereBetween('date', [
                Carbon::parse($this->fromdate)->startofDay(),
                Carbon::parse($this->todate)->endofDay(),
            ]);
        }
        return view('livewire.admins.incomereport',[
            'incomes' => $incomes->get()
        ])->layout('admins.layouts.app');
    }
}
