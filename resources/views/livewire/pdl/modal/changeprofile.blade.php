<div>
    <div wire:ignore.self class="modal fade" id="changeprofile" tabindex="-1" role="dialog" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">

            <form class="modal-content" method="POST" wire:submit.prevent="updatePicture">
                <div class="modal-header">
                    <h5 class="modal-title">Change Picture</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div class="card">
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="imageUpload" class="form-label">Upload a picture</label>
                                <input class="form-control" type="file" id="imageUpload" name="image" accept="image/*" wire:model.lazy="profile_picture">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-auto" data-bs-dismiss="modal"> Close</button>
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                  
                </div>
            </form>
        </div>
    </div>
</div>
