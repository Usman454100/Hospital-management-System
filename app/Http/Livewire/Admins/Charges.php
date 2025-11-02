<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\charges as charge;
use Illuminate\Support\Facades\DB;
class Charges extends Component
{
    public $charges, $charge_id, $charges_name, $amount, $is_active = true, $description;
    public $updateMode = false, $check = false;

    protected $rules = [
        'charges_name' => 'required|string|max:255',
        'amount' => 'required|numeric|min:0',
        'is_active' => 'boolean',
        'description' => 'nullable|string',
    ];

    public function resetFields()
    {
        $this->charge_id = null;
        $this->charges_name = '';
        $this->amount = '';
        $this->is_active = true;
        $this->description = '';
        $this->updateMode = false;
    }

    public function save()
    {
        $this->validate();
        DB::beginTransaction();
        try {
            Charge::create([
                'charges_name' => $this->charges_name,
                'amount' => $this->amount,
                'is_active' => $this->is_active,
                'description' => $this->description,
            ]);

            DB::commit(); // Save changes
            session()->flash('message', 'Charge added successfully!');
            $this->resetFields();
            $this->check = false;
        } catch (\Exception $e) {
            DB::rollBack(); // Undo changes if error occurs
            session()->flash('error', 'An error occurred while adding the charge.');
        }
    }

    public function edit($id)
    {
        $charge = Charge::findOrFail($id);
        $this->charge_id = $charge->id;
        $this->charges_name = $charge->charges_name;
        $this->amount = $charge->amount;
        $this->is_active = $charge->is_active;
        $this->description = $charge->description;
        $this->updateMode = true;
        $this->check = true;
    }

    public function update()
    {
        $this->validate();
        if ($this->charge_id) {
            DB::beginTransaction();
            try {
                $charge = Charge::findOrFail($this->charge_id);
                $charge->update([
                    'charges_name' => $this->charges_name,
                    'amount' => $this->amount,
                    'is_active' => $this->is_active,
                    'description' => $this->description,
                ]);

                DB::commit(); // Save changes
                session()->flash('message', 'Charge updated successfully!');
                $this->resetFields();
                $this->check = false;
            } catch (\Exception $e) {
                DB::rollBack(); // Undo changes if error occurs
                session()->flash('error', 'An error occurred while updating the charge.');
            }
        }
    }

    public function delete($id)
    {
        DB::beginTransaction();
        try {
            Charge::findOrFail($id)->delete();
            DB::commit(); // Save changes
            session()->flash('message', 'Charge deleted successfully!');
        } catch (\Exception $e) {
            DB::rollBack(); // Undo changes if error occurs
            session()->flash('error', 'An error occurred while deleting the charge.');
        }
    }
    public function toggleStatus($id)
    {
        $charges = charge::find($id);
        $charges->update(['is_active' => !$charges->is_active]);
        session()->flash('message', ($charges->is_active ? ' Activated ' : ' Deactivated ' ). 'Successfully.');
    }
    public function checktrue()
    {
        $this->check = true;
        $this->resetFields();
    }
    public function checkfalse()
    {
        $this->check = false;
        $this->resetFields();
    }
    public function render()
    {
        $this->charges = Charge::latest()->get();
        return view('livewire.admins.charges')->layout('admins.layouts.app');
    }
}
