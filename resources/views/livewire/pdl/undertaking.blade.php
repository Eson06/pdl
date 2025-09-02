<div>
    @section ('pageTitle',isset($pageTitle) ? $pageTitle : 'Undertaking Record')

    <ol class="breadcrumb fs-3" aria-label="breadcrumbs">
        <li class="breadcrumb-item active text-muted" aria-current="page">Undertaking Record</li>
    </ol>

    <div wire:loading>
        <div class="col-12 loading-page">
            <h1 class="">Loading<span class="animated-dots"></span></h1>
        </div>
    </div>

    <a href="#" class="btn btn-primary mb-2 mt-4" wire:click="undertakingrecordmodal({{ $pdl_id }})"> 
        <svg class="icon icon-tabler icon-tabler-plus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
            <path d="M12 5l0 14"></path>
            <path d="M5 12l14 0"></path>
        </svg>
        Add Record
    </a>

    <div class="hr-text">Undertaking Record List</div>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Entry</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($undertakings as $index => $u)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $u->date }}</td>
                    <td>{{ $u->entry }}</td>
                    <td>{{ $u->remarks }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @include('livewire.pdl.modal.undertaking')
    @push('scripts')
    <script data-navigate-once>
        document.addEventListener('livewire:navigated', () => {

            Livewire.on('openundertakingrecordModal', (event) => {
                $('#undertakingrecord').modal('show');
            });

            Livewire.on('closeundertakingrecordModal', (event) => {
                $('#undertakingrecord').modal('hide');
            });


        });

    </script>
    @endpush
</div>
