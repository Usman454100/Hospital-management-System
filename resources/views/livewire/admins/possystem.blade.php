<div>
    <!-- Optional Backdrop for Modal -->
    @if($showCheckoutModal)
        <div class="modal-backdrop fade show"></div>
    @endif

    <!-- Main POS Layout -->
    <div class="container">
        <h4 class="text-info">Point Of Sale</h4>
        <hr style="border: 0; height: 2px; background: #333; 
            background-image: linear-gradient(to right, #ccc, #138496, #ccc);">
        <div class="row">
            <!-- Left Column: Search & Held Orders -->
            <div class="col-md-6 position-relative">
                <!-- Search Bar -->
                <div class="input-group">
                    <input type="search" wire:model="search" class="form-control form-control-sm" placeholder="Search medicines...">
                </div>

                @if(!empty($search) && $medicines->isNotEmpty())
                    <ul class="list-group position-absolute mt-1 shadow" style="z-index: 1000; width:500px;">
                        @foreach($medicines as $row)
                            <li class="list-group-item d-flex justify-content-between align-items-center p-0" style="font-size:13px">
                                <span class="ml-1">{{ $row->medicine_name }}</span>
                                <span>{{ $row->medicine_code }}</span>
                                <!-- <span>{{ $row->stock_quantity }}</span> -->
                                <span>
                                        <span style="
                                            color: {{ $row->stock_quantity == 0 ? 'red' : ($row->stock_quantity < 10 ? '#FFE51E' : 'green') }};
                                            font-weight: bold;">
                                            {{ $row->stock_quantity }}
                                        </span>
                                </span>
                                <button wire:click="addToCart({{ $row->id }})" 
                                        class="btn btn-outline-secondary border-0 btn-sm" 
                                        @if($row->stock_quantity <= 0) disabled @endif>
                                    <i class="fa fa-plus"></i>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                @elseif(!empty($search))
                    <ul class="list-group position-absolute w-100 mt-1 shadow" style="z-index: 1000;">
                        <li class="list-group-item text-danger text-center">No Medicines Found.</li>
                    </ul>
                @endif

                <!-- Held Order History -->
                @if ($showContent)
                    <div class="d-flex justify-content-between mt-2">
                        <h5 class="text-info">Held Order History</h5>
                    </div>
                    <hr class="m-1 p-0" style="border: 0; height: 2px; background: #333;
                        background-image: linear-gradient(to right, #ccc, #138496, #ccc);">
                    <div class="row">
                        <div class="col-md-7 d-flex justify-content-between align-items-center">
                            <strong>Order No</strong>
                            <strong>Total Price</strong>
                            <strong>Date/Time</strong>
                        </div>
                        <div class="col-md-4 offset-1">
                            <strong>Restore</strong>
                            <strong>Delete</strong>
                        </div>
                    </div>
                    <div  style="height: 500px; overflow-y: auto;font-size:13px">
                        @foreach($heldOrders as $order)
                            <div class="row my-1">
                                <div class="col-md-8 d-flex justify-content-between align-items-center">
                                    <span>Order No.{{ $order->id }}</span>
                                    <span>${{ number_format($order->total, 2) }}</span>
                                    <span>{{ $order->created_at }}</span>
                                </div>
                                <div class="col-md-4">
                                    <button wire:click="restoreHeldOrder({{ $order->id }})" class="btn btn-info btn-sm" style="margin:2px">Restore</button>
                                    <button wire:click="deleteHeldOrder({{ $order->id }})" class="btn btn-danger btn-sm">Delete</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Right Column: Cart and Order Actions -->
            <div class="col-md-6">
                <div class="d-flex justify-content-between">
                    <h5 class="text-info">Make A Order</h5>
                    <button wire:click="toggle" class="btn btn-sm btn-info rounded">
                        {{ $showContent ? 'Hide Held History' : 'Show Held History' }}
                    </button>
                </div>
                <hr class="m-1 p-0" style="border: 0; height: 2px; background: #333;
                    background-image: linear-gradient(to right, #ccc, #138496, #ccc);">
                
                <!-- Cart Items List -->
                <div class="row">
                    <div class="col-md-8 d-flex justify-content-between align-items-center">
                        <strong>Medicine Name</strong>
                        <strong>Price</strong>
                        <strong>Quantity</strong>
                    </div>
                    <div class="col-md-4 d-flex justify-content-around">
                        <strong>Inc</strong>
                        <strong>Dec</strong>
                        <strong>Delete</strong>
                    </div>
                </div>
                <div class="content" style="height: 320px; overflow-y: auto; font-size:13px">
                    @foreach($cart as $medicineid => $item)
                        <div class="row my-1">
                            <div class="col-md-8 d-flex justify-content-between align-items-center">
                                <span>{{ $item['medicine_name'] }}</span>
                                <span>${{ number_format($item['price'], 2) }}</span>
                                <span>{{ $item['stock_quantity'] }}</span>
                            </div>
                            <div class="col-md-4 d-flex justify-content-around">
                                <button wire:click="updatequantity({{ $medicineid }}, 'inc')" class="btn btn-success btn-sm">+</button>
                                <button wire:click="updatequantity({{ $medicineid }}, 'dec')" class="btn btn-info btn-sm">-</button>
                                <button wire:click="remove({{ $medicineid }})" class="btn btn-danger btn-sm">x</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <hr style="border: 0; height: 2px; background: #333;
                    background-image: linear-gradient(to right, #ccc, #138496, #ccc);">
                
                <!-- Totals and Discount/Tax Inputs -->
                <div class="row">
                    <div class="col-md-6">
                        <p class="m-0"><strong>Subtotal:</strong> ${{ number_format($total, 2) }}</p>
                        <p class="m-0"><strong>Discount:</strong> ${{ number_format($discount, 2) }}</p>
                        <p class="m-0"><strong>Total Tax:</strong> ${{ number_format($tax, 2) }}</p>
                        <h4><strong>Total:</strong> ${{ number_format($discountedTotal, 2) }}</h4>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group d-flex align-items-center">
                            <label for="discount" class="mr-2">Discount:</label>
                            <input type="number" wire:model="discount" class="form-control form-control-sm" id="discount" placeholder="Enter discount">
                        </div>
                        <div class="form-group d-flex align-items-center mt-2">
                            <label for="tax" class="mr-2">Tax:</label>
                            <input type="number" wire:model="tax" class="form-control form-control-sm" id="tax" placeholder="Enter tax">
                        </div>
                    </div>
                </div>
                
                <!-- Order Action Buttons -->
                <div class="d-flex justify-content-around mt-1">
                    <!-- Instead of directly checking out, we initiate checkout -->
                    <button wire:click="initiateCheckout('cash')" class="btn btn-success btn-sm">Checkout (Cash)</button>
                    <button wire:click="initiateCheckout('credit')" class="btn btn-primary btn-sm">Checkout (Credit)</button>
                    <button wire:click="holdOrder" class="btn btn-secondary btn-sm">Hold Order</button>
                    <button wire:click="resetCart" class="btn btn-danger btn-sm">Suspend Order</button>
                </div>

                <!-- Alert Message -->
                    @if(session()->has('message'))
                        <div id="alert-message" class="alert alert-sm alert-danger position-fixed alert-dismissible fade show" 
                             style="bottom: 20px; right: 20px; border-radius: 30px; z-index: 1050;">
                            {{ session('message') }}
                        </div>
                    
                        <script>
                            // Automatically hide the alert after 5 seconds
                            setTimeout(function() {
                                var alertMessage = document.getElementById('alert-message');
                                if (alertMessage) {
                                    alertMessage.style.display = 'none';
                                }
                            }, 5000); // 5000 milliseconds = 5 seconds
                        </script>
                    @endif
                    <!-- Alert Message -->
                    @if(session()->has('successmessage'))
                        <div id="alert-message" class="alert alert-sm alert-success position-fixed alert-dismissible fade show" 
                             style="bottom: 20px; right: 20px; border-radius: 30px; z-index: 1050;">
                            {{ session('successmessage') }}
                        </div>
                    
                        <script>
                            // Automatically hide the alert after 5 seconds
                            setTimeout(function() {
                                var alertMessage = document.getElementById('alert-message');
                                if (alertMessage) {
                                    alertMessage.style.display = 'none';
                                }
                            }, 5000); // 5000 milliseconds = 5 seconds
                        </script>
                    @endif
            </div>
        </div>
    </div>
        <!-- Checkout Modal -->
     <div class="modal fade @if($showCheckoutModal) show @endif" 
         style="display: @if($showCheckoutModal) block @else none @endif;" 
         tabindex="-1" role="dialog" 
         aria-labelledby="checkoutModalLabel" 
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="checkoutModalLabel" class="modal-title">Confirm Checkout & Print</h5>
                    <button type="button" class="close" wire:click="toggleCheckoutModal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="printableArea">
                    <h4 class="text-center">Health Care Hospital</h4>
                    <div class="d-flex justify-content-center">
                        <p>contact@hospital.com | +123 456 7890 | xyzhospital.com </p>
                    </div>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Medicine</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart as $id => $item)
                                <tr>
                                    <td>{{ $item['medicine_name'] }}</td>
                                    <td>${{ number_format($item['price'], 2) }}</td>
                                    <td>{{ $item['stock_quantity'] }}</td>
                                    <td>${{ number_format($item['price'] * $item['stock_quantity'], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                <div>
                    <div class="d-flex justify-content-between">
                        <strong>Subtotal:</strong>
                        <p class="ml-3"> ${{ number_format($total, 2) }}</p>
                    </div>
                    <hr class="m-0 p-1">
                    <div class="d-flex justify-content-between">
                    <p><strong>Discount:</strong> ${{ number_format($discount, 2) }} </p> 
                    <p><strong> Tax:</strong> ${{ number_format($tax, 2) }} </p> 
                    <p><strong>Payment Type:</strong> {{ ucfirst($paymentType) }}</p>
                    </div>        
                    <hr class="m-0 p-1">
                    <h5 class="d-flex justify-content-end"><strong>Total:</strong> ${{ number_format($discountedTotal, 2) }} </h5>                
                </div>
            </div>
                <div class="modal-footer d-flex justify-content-around">
                    <!-- Print Button -->
                    <!-- <button class="btn btn-primary" onclick="printModalBody()">Print</button> -->
                    <button wire:click="holdOrder" class="btn btn-info btn-sm">Hold Order</button>
                    <button wire:click="confirmCheckout" class="btn btn-warning btn-sm">Confirm Order</button>
                    <button type="button" class="btn btn-success btn-sm" wire:click="confirmCheckout" onclick="printModalBody()">Confirm & Print</button>
                    <button wire:click="resetCart" class="btn btn-danger btn-sm">Suspend Order</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Print Modal Functionality -->
     <script>
        function printModalBody() {
            var content = document.getElementById("printableArea").innerHTML;
            var printWindow = window.open("", "", "width=800,height=600");
            printWindow.document.write("<html><head><title>Print Receipt</title>");
            printWindow.document.write("</head><body>");
            printWindow.document.write(content);
            printWindow.document.write("</body></html>");
            printWindow.document.close();
            printWindow.print();
        }
    </script>
</div>
