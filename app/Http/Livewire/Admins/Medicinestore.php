<?php
namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\Medicine;
use Livewire\WithPagination;

class Medicinestore extends Component
{
    use WithPagination;

    public $medicine_name, $medicine_code, $category, $description, $brand, $price, $purchase_price;
    public $stock_quantity, $expiration_date, $supplier_name, $dosage;
    public $editing = false, $medicineId;
    public $editMode = false;
    public $check = false;
    public $modalVisible = false;
    public $search = ''; // Search input
    protected $queryString = ['search']; // Bind search query to URL

    public function true() { $this->check = true; }
    public function false() { $this->check = false; }
    public function editMode() { $this->editMode = false; }
    public function updatingSearch()
    {
        $this->resetPage(); // Reset pagination when searching
    }
    public function save()
    {
        $this->validate([
            'medicine_name' => 'required|string|max:255',
            'medicine_code' => 'required|unique:medicines,medicine_code,',
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'brand' => 'required|string|max:255',
            'price' => 'required|numeric',
            'purchase_price' => 'required|numeric',
            'stock_quantity' => 'required|integer',
            'expiration_date' => 'required|date',
            'supplier_name' => 'required|string|max:255',
            'dosage' => 'required|string|max:255',
        ]);

        Medicine::create([
            'medicine_name' => $this->medicine_name,
            'medicine_code' => $this->medicine_code,
            'category' => $this->category,
            'description' => $this->description,
            'brand' => $this->brand,
            'price' => $this->price,
            'purchase_price' => $this->purchase_price,
            'stock_quantity' => $this->stock_quantity,
            'expiration_date' => $this->expiration_date,
            'supplier_name' => $this->supplier_name,
            'dosage' => $this->dosage,
        ]);

        session()->flash('message', 'Medicine Added Successfully.');
        $this->resetform();
        $this->check = false;
    }

    public function edit($id)
    {
        $medicine = Medicine::find($id);
        $this->medicineId = $medicine->id;
        $this->medicine_name = $medicine->medicine_name;
        $this->medicine_code = $medicine->medicine_code;
        $this->category = $medicine->category;
        $this->description = $medicine->description;
        $this->brand = $medicine->brand;
        $this->price = $medicine->price;
        $this->purchase_price = $medicine->purchase_price;
        $this->stock_quantity = $medicine->stock_quantity;
        $this->expiration_date = $medicine->expiration_date;
        $this->supplier_name = $medicine->supplier_name;
        $this->dosage = $medicine->dosage;
        $this->editMode = true;
    }

    public function update()
    {
        $this->validate([
            'medicine_name' => 'required|string|max:255',
            'medicine_code' => 'required',
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'brand' => 'required|string|max:255',
            'price' => 'required|numeric',
            'purchase_price' => 'required|numeric',
            'stock_quantity' => 'required|integer',
            'expiration_date' => 'required|date',
            'supplier_name' => 'required|string|max:255',
            'dosage' => 'required|string|max:255',
        ]);

        $medicine = Medicine::find($this->medicineId);
        $medicine->update([
            'medicine_name' => $this->medicine_name,
            'medicine_code' => $this->medicine_code,
            'category' => $this->category,
            'description' => $this->description,
            'brand' => $this->brand,
            'price' => $this->price,
            'purchase_price' => $this->purchase_price,
            'stock_quantity' => $this->stock_quantity,
            'expiration_date' => $this->expiration_date,
            'supplier_name' => $this->supplier_name,
            'dosage' => $this->dosage,
        ]);

        session()->flash('message', 'Medicine Updated Successfully.');
        $this->resetform();
        $this->editMode = false;
        $this->check = false;
    }

    public function delete($id)
    {
        $medicine = Medicine::find($id);
        $medicine->delete();
        session()->flash('message', 'Medicine Deleted Successfully.');
        $this->resetform();
    }

    public function showmedicine($id)
    {
        $this->medicine = Medicine::findOrFail($id);
        $this->modalVisible = true;
    }

    public function closeModal()
    {
        $this->modalVisible = false;
    }

    public function resetform()
    {
        $this->reset(['medicine_name', 'medicine_code', 'category', 'description', 'brand', 'price', 'purchase_price', 'stock_quantity', 'expiration_date', 'supplier_name', 'dosage', 'medicineId']);
    }

    public function render()
    {
        $medicines = Medicine::where('medicine_name', 'like', '%' . $this->search . '%')
        ->orwhere('medicine_code', 'like', '%' . $this->search . '%')
        ->orderBy('medicine_name', 'asc')
        ->get();
        return view('livewire.admins.medicinestore', compact('medicines'))->layout('admins.layouts.app');
    }
}
