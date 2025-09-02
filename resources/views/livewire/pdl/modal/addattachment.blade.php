<div>
    <div wire:ignore.self class="modal fade" id="addattachment" tabindex="-1" role="dialog" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">

            <form class="modal-content" method="POST" wire:submit.prevent="storeattachment">
                <div class="modal-header">
                    <h5 class="modal-title">Add Attachment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div class="card-body">
                        <div class="mb-3">
                            <label for="filename" class="form-label">Filename</label>
                            <input class="form-control" type="text" id="filename" wire:model.lazy="filename" placeholder="Enter file name">
                            @error('filename')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    
                        <div class="mb-3">
                            <label for="fileattachment" class="form-label">Upload picture(s)</label>
                            <input class="form-control" type="file" id="fileattachment" accept="image/*" multiple wire:model.lazy="fileattachments">
                            @error('fileattachments.*')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    

                    <hr>

                    @if ($fileattachments)
                    <div class="row mb-3">
                        @foreach ($fileattachments as $image)
                            <div class="col-6 col-md-3 mb-2 d-flex justify-content-center">
                                <img src="{{ $image->temporaryUrl() }}"
                                     class="img-thumbnail"
                                     style="width: 120px; height: 120px; object-fit: cover;">
                            </div>
                        @endforeach
                    </div>
                @endif
                

                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-auto" data-bs-dismiss="modal"> Close</button>
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                  
                </div>
            </form>
        </div>
    </div>
</div>
