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
                        <h5 class="mt-2">HMS Bed</h5>
                        <div wire:click="show_create_form" class="btn btn-sm btn-outline-light mt-2" style="border-radius:30px">Add New</div>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover" style="" id="">
                        <thead>
                            <tr>
                                <th class="text-center">Bed No</th>
                                <th class="text-center">Room No</th>
                                <th class="text-center">Patient</th>
                                <th class="text-center">Phone</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Alloted Time</th>
                                <th class="text-center">Descharge Time</th>
                                <th class="text-center">Actions</th>
                            </tr> 
                        </thead>
                        <tbody>
                            @forelse ($beds as $bed)
                                <tr>
                                    <td class="text-center">Bed-{{ $bed->id }}</td>
                                    <td class="text-center">{{ $bed->room->room_no }}</td>
                                    <td class="text-center">{{ $bed->patient->patient_name }}</td>
                                    <td class="text-center">{{ $bed->patient->phone }}</td>
                                    <td class="text-center">{{ $bed->status }}</td>
                                    <td class="text-center">{{ $bed->alloted_time ?? 'Null' }}</td>
                                    <td class="text-center">{{ $bed->discharge_time ?? '--' }}</td>
                                    <td class="text-center">
                                        <button wire:click="show_edit_form({{ $bed->id }})"
                                            class="btn btn-outline-info btn-rounded"><i class="fas fa-pen"></i></button>
                                        <button wire:click="delete({{ $bed->id }})"
                                            onclick="return confirm('{{ __('Are You Sure ?') }}')"
                                            class="btn btn-outline-danger btn-rounded"><i
                                                class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            @empty
                                <td class="text-warning">{{ __('Null') }}</td>
                                <td class="text-warning">{{ __('Null') }}</td>
                                <td class="text-warning">{{ __('Null') }}</td>
                                <td class="text-warning">{{ __('Null') }}</td>
                                <td class="text-warning">{{ __('Null') }}</td>
                                <td class="text-warning">{{ __('Null') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $beds->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
