<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Report;
class Reporttest extends Component
{
    public $report_name,$report_price,$report_category,$reportid;
    public $editMode = false;
    public $showform = null;
    public function mount()
    {
        $this->report = report::all();
    }
    public function show()
    {
        $this->showform = !$this->showform;
        $this->resetform();
        $this->editMode = false;
    }
    protected $rules = [
        //Validation Rules
        'report_name' => 'required',
        'report_price' => 'required',
        'report_category' => 'required',
    ];
    public function save()
    {
        $this->validate();
        // Save Data In DB
        Report::create([
            'report_name' => $this->report_name,
            'report_price' => $this->report_price,
            'report_category' => $this->report_category,
        ]);
        $this->resetform();
        $this->mount();
        session()->flash('message','New! Reports Created Successfully.');
    }
    public function edit($id)
    {
        $report = report::find($id);
        $this->reportid = $report->id;
        $this->report_name = $report->report_name;
        $this->report_price = $report->report_price;
        $this->report_category = $report->report_category;
        $this->editMode = true;
    }
    public function update()
    {
        $this->validate();
        // Save Data In DB
        $report = report::find($this->reportid);
        $report->update([
            'report_name' => $this->report_name,
            'report_price' => $this->report_price,
            'report_category' => $this->report_category,
        ]);
        $this->resetform();
        $this->mount();
        $this->editMode = false;
        session()->flash('message','Update! Reports Updated Successfully.');
    }
    public function delete($id)
    {
        $report = report::find($id);
        $report->delete();
        $this->mount();
        session()->flash('message','Delete! Reports Deleted Successfully.');
    }
    public function editandshow($id)
    {
        $this->edit($id);
        $this->show();
    }
    public function resetform()
    {
        // Reset Inputs 
        $this->reset(['report_name','report_price','report_category','reportid']);
    }
    public function render()
    {
        return view('livewire.reporttest')->layout('admins.layouts.app');
    }
}
