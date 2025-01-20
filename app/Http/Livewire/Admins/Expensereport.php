<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\expense;
use Carbon\Carbon;
class Expensereport extends Component
{
    public $fromdate = '';
    public $todate = '';
    public function mount()
    {
        $this->fromdate = Carbon::now()->format('Y-m-d'); // By default Current Date
        $this->todate = Carbon::now()->format('Y-m-d');   // By default Current Date
    }
    public function render()
    {
        $expense = expense::query();
        // Search Data from Date - To Date
        if ($this->fromdate && $this->todate) {
            $expense->WhereBetween('date',[
                Carbon::parse($this->fromdate)->startofDay(),
                Carbon::parse($this->todate)->endofDay(),
            ]);
        }
        return view('livewire.admins.expensereport',[
            'expense' => $expense->get()
        ])->layout('admins.layouts.app');
    }
}
