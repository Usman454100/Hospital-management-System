<?php

namespace App\Http\Livewire\Admins;

use App\Models\doctor;
use Livewire\Component;
use App\Models\block;
use App\Models\department;
use Livewire\WithPagination;

class Blocks extends Component
{

    use WithPagination;


    protected $paginationTheme = 'bootstrap';

    public $blockname,$blockcode,$status,$department;

    public $edit_item_id;
    public $button_text = "Add New";

    public $_page;
    public function mount()
    {
        $this->departments = department::where('active', true)->get();
        $this->_page = 'index';
    }

    public function show_create_form()
    {
        $this->_page = "create";
    }

    public function show_edit_form($id)
    {
        $this->_page = "edit";
        $this->edit_item_id = $id;
        $item = block::find($id);
        $this->blockname = $item->blockname;
        $this->blockcode = $item->blockcode;
        $this->department = $item->department;
    }

    public function show_index()
    {
        $this->_page = "index";
    }

    public function add_item()
    {
        $this->validate([
            'blockname' => "required",
            'blockcode' => "required",
            'department' => "required",
        ]);
        block::create([
            'blockname' => $this->blockname,
            'blockcode' => $this->blockcode,
            'department' => $this->department,
            'status' => true,
        ]);
        $this->blockname = "";
        $this->blockcode = "";
        $this->department = "";
        session()->flash('message', 'Block Added successfully.');
        $this->_page = "index";
    }

    public function update()
    {
        $this->validate([
            'blockname' => "required",
            'blockcode' => "required",
            'department' => "required",
        ]);

        $item = block::findOrFail($this->edit_item_id);
        $item->blockname = $this->blockname;
        $item->blockcode = $this->blockcode;
        $item->department = $this->department;
        $item->save();
        $this->blockname = "";
        $this->blockcode = "";
        $this->department = "";
        $this->edit_item_id = "";
        $this->_page = "index";
        session()->flash('message', 'Block Updated Successfully.');
    }

    public function delete($IdToDelete)
    {
        block::findOrFail($IdToDelete)->delete();
        session()->flash('message', 'Block Deleted Successfully.');
        $this->doctor = "";
    }
    public function toggleStatus($id)
    {
        $active = block::find($id);
        $active->update(['status' => !$active->status]);
        $this->mount();
        session()->flash('message','Status ' . ($active->status ? ' Activated' : ' Deactivated') . ' Successfully.');
    }
    public function render()
    {
        if ($this->_page == "index") { 
            return view('livewire.admins.block.index', [
                'blocks' => block::latest()->paginate(10),
            ])->layout('admins.layouts.app');
        } else if ($this->_page == "create") {
            return view('livewire.admins.block.create');
        } else if ($this->_page == "edit") {
            return view('livewire.admins.block.edit');
        }
    }
}
