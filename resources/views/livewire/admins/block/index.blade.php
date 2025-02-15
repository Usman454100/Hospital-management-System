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
                        <h5 class="mt-2">Blocks</h5>
                        <div wire:click="show_create_form" class="btn btn-sm btn-outline-light mt-2" style="border-radius:30px">Add New</div>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th class="text-center">ID</th>
                                    <th class="text-center">Name</th>
                                    <th class="text-center">Block No</th>
                                    <th class="text-center">Dated</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse ($blocks as $block)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td class="text-center">{{ Str::title($block->blockname) }}</td>
                                    <td class="text-center">Block-{{ $block->blockcode }}</td>
                                    <td class="text-center">{{ $block->created_at }}</td>
                                    <td class="text-center">
                                        <button wire:click="show_edit_form({{ $block->id }})"
                                            class="btn btn-outline-info btn-rounded"><i class="fas fa-pen"></i></button>
                                        <button wire:click="delete({{ $block->id }})" onclick="alert('Are You Sure To Delete This Block.')"
                                            class="btn btn-outline-danger btn-rounded"><i
                                                class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            @empty
                                <td class="text-warning text-center" colspan="5">Data Not Found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $blocks->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
