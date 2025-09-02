<div>
    <div wire:ignore.self class="modal fade" id="undertakingrecord" tabindex="-1" role="dialog" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">

            <form class="modal-content" method="POST" wire:submit.prevent="adduntertakingrecord">
                <div class="modal-header">
                    <h5 class="modal-title">Undertaking Record</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                
                    <div class="card-body">

                        <div class="mb-3">
                            <label for="date" class="form-label">Date</label>
                            <input class="form-control" type="date" id="date" wire:model.lazy="date" placeholder="Enter Date">
                            @error('date')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="entry" class="form-label">Entry</label>
                            <input class="form-control" type="text" id="entry" wire:model.lazy="entry" placeholder="Enter Entry">
                            @error('entry')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="remarks" class="form-label">Remarks</label>
                            <input class="form-control" type="text" id="remarks" wire:model.lazy="remarks" placeholder="Enter Remarks">
                            @error('remarks')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                   
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-auto" data-bs-dismiss="modal"> Close</button>
                    <button type="submit" class="btn btn-primary">Add</button>
                  
                </div>
            </form>
        </div>
    </div>
</div>
