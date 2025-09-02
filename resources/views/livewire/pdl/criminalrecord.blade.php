<div>
    @section ('pageTitle',isset($pageTitle) ? $pageTitle : 'Criminal Record')

    @if(auth('web')->check())
    <ol class="breadcrumb fs-3 d-print-none" aria-label="breadcrumbs">
        <li class="breadcrumb-item active text-muted" aria-current="page">Criminal Record</a></li>
    </ol>
    @endif

    <div wire:loading>
        <div class="col-12 loading-page">
            <h1 class="">Loading<span class="animated-dots"></span></h1>
        </div>
    </div>

    
    <a href="#" class="btn btn-primary mb-2 mt-4" wire:click="criminalrecordmodal({{ $pdl_id }})"> 
     <svg class="icon icon-tabler icon-tabler-plus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
         <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
         <path d="M12 5l0 14"></path>
         <path d="M5 12l14 0"></path>
     </svg>
     Add Record
 </a>
 <div class="hr-text">Criminal Record History</div>

 <div class="row">
         <div class="col-12 col-md-12 col-sm-12">
     
             <div class="input-icon mb-3 ms-auto">
                 <input type="text" value="" class="form-control" placeholder="Search" wire:model.live.debounce.500ms="Search">
                 <span class="input-icon-addon">
                     <div class="spinner-border spinner-border-sm text-secondary" role="status" wire:loading wire:target="Search"></div>
                     <svg wire:loading.attr="hidden" wire:target="Search"  class="icon icon-tabler icon-tabler-search" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                     <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                     <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"></path>
                     <path d="M21 21l-6 -6"></path>
                     </svg>
                 </span>
             </div>
     
             @if($count != 0)
             <div class="text-md-left text-muted text-center my-4">
                 Showing
                 <strong>{{ $limitPerPage }}</strong>
                     of
                 <strong>{{ $count }}</strong>
                 {{ Str::plural('Entry',$count)}}
             </div>
             @endif
         </div>
     </div>

     <div class="table-responsive">
        <table class="table table-striped table-hover align-middle shadow-sm rounded">
            <thead class="bg-primary text-white">
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Crime Description</th>
                    <th>Trial Court</th>
                    <th>Sentenced</th>
                    <th>Confinement</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($criminal_records as $index => $criminal_record)
                    <tr>
                        <td class="fw-bold">{{ $index + 1 }}</td>
                        <td>{{ $criminal_record->Date }}</td>
                        <td>{{ $criminal_record->CrimeDescription }}</td>
                        <td>{{ $criminal_record->TrialCourt }}</td>
                        <td>{{ $criminal_record->Sentenced }}</td>
                        <td>{{ $criminal_record->Confinement }}</td>
                        <td>
                            @if($criminal_record->Status === 'Active')
                                <span class="badge bg-success">Active</span>
                            @elseif($criminal_record->Status === 'Closed')
                                <span class="badge bg-secondary">Closed</span>
                            @else
                                <span class="badge bg-warning text-dark">{{ $criminal_record->Status }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-exclamation-circle"></i> No records found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    

@if ($hasMore)
    <div class="text-center my-3">
        <a href="#" class="btn btn-primary" wire:click.prevent="loadMore()">Load More Data</a>
    </div>
@endif

 

    @include('livewire.pdl.modal.criminalrecord')
    @push('scripts')
    <script data-navigate-once>
        document.addEventListener('livewire:navigated', () => {

            Livewire.on('opencriminalrecordModal', (event) => {
                $('#criminalrecord').modal('show');
            });

            Livewire.on('closecriminalrecordModal', (event) => {
                $('#criminalrecord').modal('hide');
            });


        });

    </script>
    @endpush
</div>
