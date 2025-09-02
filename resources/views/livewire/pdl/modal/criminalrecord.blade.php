<div>
    <div wire:ignore.self class="modal fade" id="criminalrecord" tabindex="-1" role="dialog" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">

            <form class="modal-content" method="POST" wire:submit.prevent="addcrimerecord">
                <div class="modal-header">
                    <h5 class="modal-title">Criminal Record</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                
                    <div class="card-body">

                        <div class="mb-3">
                            <label for="Date" class="form-label">Date</label>
                            <input class="form-control" type="date" id="Date" wire:model.lazy="Date" placeholder="Enter Date">
                            @error('Date')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="CrimeDescription" class="form-label">Description</label>
                            <input class="form-control" type="text" id="CrimeDescription" wire:model.lazy="CrimeDescription" placeholder="Enter Description">
                            @error('CrimeDescription')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="TrialCourt" class="form-label">Trial Court</label>
                            <input class="form-control" type="text" id="TrialCourt" wire:model.lazy="TrialCourt" placeholder="Enter Trial Court">
                            @error('TrialCourt')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="Sentenced" class="form-label">Sentenced</label>
                            <input class="form-control" type="text" id="Sentenced" wire:model.lazy="Sentenced" placeholder="Enter Sentenced">
                            @error('Sentenced')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="Confinement" class="form-label">Confinement</label>
                            <input class="form-control" type="text" id="Confinement" wire:model.lazy="Confinement" placeholder="Enter Confinement">
                            @error('Confinement')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="Status" class="form-label">Status</label>
                            <input class="form-control" type="text" id="Status" wire:model.lazy="Status" placeholder="Enter Status">
                            @error('Status')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="attachment" class="form-label">Upload picture(s)</label>
                            <input class="form-control" type="file" id="attachment" accept="image/*" multiple wire:model.lazy="attachments">
                            @error('attachments.*')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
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
