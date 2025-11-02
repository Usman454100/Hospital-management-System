<div>
    <link href="/css/card.css" rel="stylesheet">
    @if (session()->has('message'))
       <div class="container-fluid">
        <div class="row justify-content-end"> 
            <div class="col-md-4">
                <div class="alert shadow alert-sm" style="max-width: 300px;border-radius : 30px;animation : slide-in-right 0.5s forwards">
                    <span>{{ session('message') }}</span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
        </div>
       </div>
    @endif
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="custom-card card">
                    <div class="card-header py-2 d-flex justify-content-between">
                        <h5 class="mt-2">HMS Rooms</h5>
                        <div class="btn btn-sm btn-outline-light mt-2" wire:click="show_create_form" style="border-radius:30px">Add New</div>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover" style="" id="">
                        <thead>
                            <tr>
                                <th>Sr.No</th>
                                <th>Room Type</th>
                                <th>Room No</th>
                                <th>Block Name</th>
                                <th>Block Code</th>
                                <th>Avaialble</th>
                                <th>Created_at</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rooms as $room)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ ucfirst($room->type) }}</td>
                                    <td>{{ ucfirst($room->room_no) }}</td>
                                    <td>{{ $room->blocknamecode->blockname ?? null }}</td>
                                    <td>{{ $room->blocknamecode->blockcode ?? null }}</td> 
                                    <td>{{ ucfirst($room->status) }}</td>
                                    <td>{{ $room->created_at }}</td>
                                    <td>
                                        <button wire:click="show_edit_form({{ $room->id }})"
                                            class="btn btn-outline-info btn-rounded"><i class="fas fa-pen"></i></button>
                                        <button wire:click="delete({{ $room->id }})"
                                            onclick="return confirm('{{ __('Are You Sure ?') }}')"
                                            class="btn btn-outline-danger btn-rounded"><i
                                                class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            @empty
                                <td class="text-warning text-center">Data not Found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $rooms->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    
        </div>
