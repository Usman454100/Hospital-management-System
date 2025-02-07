<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\Medicine;
use App\Models\Sale;
use App\Models\HoldOrder;
 
class Possystem extends Component
{
    // Public properties (variables) that can be accessed in the view
    public $search = ''; // For searching products
    public $cart = []; // Array to store items in the cart
    public $discount = 0; // Discount amount
    public $tax = 0; // Tax amount
    public $total = 0; // Total amount before discount and tax
    public $discountedTotal = 0; // Total amount after discount and tax
    public $heldOrders = []; // Array to store held orders
    public $showContent = false; // To show/hide hold order history
    public $showModal = false; // To show/hide other modals
    public $showCheckoutModal = false; // To show/hide checkout modal
    public $paymentType = ''; // To store the payment type (e.g., cash, card)

    // This method runs when the component is initialized
    public function mount()
    {
        $this->fetchHeldOrders(); // Fetch held orders when the component loads
    }

    // Toggle the visibility of the hold order history
    public function toggle()
    {
        $this->showContent = !$this->showContent;
    }

    // Toggle the visibility of other modals
    public function toggleModal()
    {
        $this->showModal = !$this->showModal;
    }

    // Toggle the visibility of the checkout modal
    public function toggleCheckoutModal()
    {
        $this->showCheckoutModal = !$this->showCheckoutModal;
    }

    // Add a product to the cart
    public function addToCart($medicineid)
    {
        $medicine = Medicine::find($medicineid); // Find the medicine by ID
        if (!$medicine) return; // If medicine not found, return
  
        // Check if the medicine is out of stock
        if ($medicine->stock_quantity <= 0) {
            session()->flash('message', 'This medicine is out of stock!');
            return;
        }

        // If the medicine is already in the cart, increase its quantity
        if (isset($this->cart[$medicineid])) {
            if ($medicine->stock_quantity > $this->cart[$medicineid]['stock_quantity']) {
                $this->cart[$medicineid]['stock_quantity']++;
            } else {
                session()->flash('message', 'Not enough stock available!');
            }
        } else {
            // If the medicine is not in the cart, add it
            $this->cart[$medicineid] = [
                'medicine_name'  => $medicine->medicine_name,
                'price'          => $medicine->price,
                'stock_quantity' => 1,
            ];
        }
        $this->updateTotal(); // Update the total amount
    }

    // Update the quantity of a product in the cart
    public function updatequantity($medicineid, $type)
    {
        if (isset($this->cart[$medicineid])) {
            if ($type === 'inc') {
                $this->cart[$medicineid]['stock_quantity']++; // Increase quantity
            } elseif ($type === 'dec' && $this->cart[$medicineid]['stock_quantity'] > 1) {
                $this->cart[$medicineid]['stock_quantity']--; // Decrease quantity
            }
            $this->updateTotal(); // Update the total amount
        }
    }

    // Remove a product from the cart
    public function remove($medicineid)
    {
        unset($this->cart[$medicineid]); // Remove the item from the cart
        $this->updateTotal(); // Update the total amount
    }

    // Update the total amount and apply discount
    private function updateTotal()
    {
        $this->total = 0;
        foreach ($this->cart as $item) {
            $this->total += $item['price'] * $item['stock_quantity']; // Calculate total
        }
        $this->applyDiscount(); // Apply discount and tax
    }

    // Apply discount and tax to the total amount
    public function applyDiscount()
    {
        $this->discountedTotal = max($this->total - $this->discount, 0); // Apply discount
        $this->discountedTotal += ($this->discountedTotal * $this->tax) / 100; // Apply tax
    }

    // Reset the cart and all related values
    public function resetCart()
    {
        $this->cart = [];
        $this->discount = 0;
        $this->tax = 0;
        $this->total = 0;
        $this->discountedTotal = 0;
    }

    // Update the discount and recalculate the total
    public function updatedDiscount()
    {
        $this->applyDiscount();
    }

    // Initiate the checkout process
    public function initiateCheckout($paymentType)
    {
        if (empty($this->cart)) {
            session()->flash('message', 'Oops! Cart is empty.');
            return;
        }
        $this->paymentType = $paymentType; // Set the payment type
        $this->showCheckoutModal = true; // Show the checkout modal
    }

    // Confirm the checkout and process the order
    public function confirmCheckout()
    {
        // Reduce stock for each item in the cart
        foreach ($this->cart as $id => $item) {
            $medicine = Medicine::find($id);
            if ($medicine && $medicine->stock_quantity >= $item['stock_quantity']) {
                $medicine->decrement('stock_quantity', $item['stock_quantity']); // Decrease stock
            }
        }

        // Create a sale record in the database
        Sale::create([
            'cart'         => json_encode($this->cart), // Save cart as JSON
            'total'        => $this->total,
            'discount'     => $this->discount,
            'tax'          => $this->tax,
            'payment_type' => $this->paymentType,
        ]);

        // Reset the cart and close the modal
        $this->resetCart();
        session()->flash('successmessage', 'Order completed successfully!');
        $this->showCheckoutModal = false;
    }

    // Hold the current order
    public function holdOrder()
    {
        if (empty($this->cart)) {
            session()->flash('message', 'Cart is empty!');
            return;
        }

        // Create a held order record in the database
        HoldOrder::create([
            'cart'     => json_encode($this->cart),
            'total'    => $this->total,
            'discount' => $this->discount,
        ]);

        $this->resetCart(); // Reset the cart
        $this->fetchHeldOrders(); // Fetch the updated list of held orders
        session()->flash('message', 'Order held successfully!');
    }

    // Fetch all held orders from the database
    public function fetchHeldOrders()
    {
        $this->heldOrders = HoldOrder::all();
    }

    // Restore a held order to the cart
    public function restoreHeldOrder($orderId)
    {
        $heldOrder = HoldOrder::find($orderId);
        if (!$heldOrder) return;

        $this->cart = json_decode($heldOrder->cart, true); // Restore cart
        $this->total = $heldOrder->total; // Restore total
        $this->discount = $heldOrder->discount; // Restore discount
        $this->applyDiscount(); // Apply discount and tax

        $heldOrder->delete(); // Delete the held order
        $this->fetchHeldOrders(); // Fetch the updated list of held orders
    }

    // Delete a held order
    public function deleteHeldOrder($orderId)
    {
        HoldOrder::find($orderId)->delete(); // Delete the held order
        $this->fetchHeldOrders(); // Fetch the updated list of held orders
    }

    // Render the view for the component
    public function render()
    {
        $medicines = [];
        if (!empty($this->search)) {
            // Search for medicines by name
            $medicines = Medicine::where('medicine_name', 'like', "%{$this->search}%")->get();
        }
        return view('livewire.admins.possystem', compact('medicines'))->layout('admins.layouts.app');
    }
}