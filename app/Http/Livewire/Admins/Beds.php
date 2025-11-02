<?php

namespace App\Http\Livewire\Admins;

use App\Models\beds as ModelsBeds;
use App\Models\block;
use App\Models\rooms;
use Livewire\Component;
use Livewire\WithPagination;
 
class Beds extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap'; 
    public $block_id, $type, $room_no, $bed_no, $status,$rooms = [],
    $roomtypes=['room','ward'],$editmode = false,$check = false;
    protected $rules = [
        'block_id' => 'required',
        'type' => 'required',
        'room_no' => 'required',
        'bed_no' => 'required',
        'status' => 'required',
    ];
    protected $messages = [
        'block_id.required' => 'The Block Field Is Required.',
        'type.required'     => 'The Room Type Field Is Required.',
        'room_no.required'  => 'The Room No Field Is Required.',
        'bed_no.required'   => 'The Bed No Field Is Required.',
        'status.required'   => 'The Status Field Is Required.',
    ];
    public function save()
    {
        $validate = $this->validate();
        $beds = ModelsBeds::create($validate);
        session()->flash('message', 'Bed No: ' . $this->bed_no . ' Created Successfully.');
        $this->resetform();
        $this->check = false;
    }
    public function edit($id)
    {
       $bed = ModelsBeds::find($id);
    if ($bed) {
        $this->edit_id = $id;
        $this->block_id = $bed->block_id;
        $this->type = $bed->type;
        $this->room_no = $bed->room_no;
        $this->bed_no = $bed->bed_no;
        $this->status = $bed->status;
        $this->editmode = true;
        $this->check = true;
    }
    $this->rooms = Rooms::where('block_id', $bed->block_id)->pluck('room_no', 'id');
    }
    public function update()
    {
        $validate = $this->validate();
        $bed = ModelsBeds::find($this->edit_id);
        $bed->update($validate);
        session()->flash('message', 'Bed No: ' . $this->bed_no . ' Updated Successfully.');
        $this->resetform();
        $this->editmode = false;
        $this->check = false;
    }
    public function delete($id)
    {
        $bed = ModelsBeds::find($id);
        if ($bed) {
        $this->bed_no = $bed->bed_no;
        }
        $bed->delete();
        session()->flash('message', 'Bed No: ' . $this->bed_no . ' Deleted Successfully.');
        $this->resetform();
    }
    public function updatedBlockId($value)
    {
        // Fetch rooms based on selected block_id
        $this->rooms = Rooms::where('block_id', $value)->pluck('room_no', 'id');
        $this->room_no = null; // Reset selected room when block changes
    }
    public function resetform()
    {
        $this->reset(['block_id','type','room_no','bed_no','status']);
    }
    public function checktrue()
    {
        $this->check = true;
    }
    public function checkfalse()
    {
        $this->check = false;
    }
    public function render()
    {
        return view('livewire.admins.beds.beds',[
            'bed' => ModelsBeds::all(),
            'blocks' => block::all()
        ])->layout('admins.layouts.app');
    }
}
