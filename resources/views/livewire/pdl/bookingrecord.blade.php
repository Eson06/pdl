<div>
    @section ('pageTitle',isset($pageTitle) ? $pageTitle : 'Booking Record')

    <ol class="breadcrumb fs-3" aria-label="breadcrumbs">
        <li class="breadcrumb-item active text-muted" aria-current="page">Booking Record</li>
    </ol>

    <div wire:loading>
        <div class="col-12 loading-page">
            <h1 class="">Loading<span class="animated-dots"></span></h1>
        </div>
    </div>

    <div class="hr-text">Booking Record List</div>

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
    
    <div class="row">
        @forelse ($pdlinfos as $index => $pdlinfo)
        <div class="col-12 col-md-12 col-sm-12 my-2" wire:key="{{ $pdlinfo->id }}">

            <div class="card  @if($index % 2 == 0) bg-gray-500 @endif">
                <div class="card-header">
                  <div>
                    <div class="row align-items-center">

                        <div class="col">
                            <div class="card-title">
                                {{ $pdlinfo->firstname }} {{ $pdlinfo->middlename }} {{ $pdlinfo->lastname }} - {{ $pdlinfo->allias }}
                               
                            </div>
    
    
                          </div>
                          <div class="card-description">
                            {{$pdlinfo->prison_number}}
                          </div>

                    </div>
                  </div>


                  <div class="card-actions">

                    <a href="#" class="btn-action" data-bs-toggle="dropdown">
                        <svg  class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"></path><path d="M12 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"></path><path d="M12 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"></path></svg>
                      </a>
                      <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <a class="dropdown-item" href="{{ route('pdl.bookingdetail', $pdlinfo->prison_number)}}" wire:navigate>
                            <svg  class="icon icon-tabler icon-tabler-edit mx-2" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"></path>
                                <path
                                    d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6">
                                </path>
                            </svg>
                            View Booking Detail
                        </a>

                  
                      </div>
                  </div>

                </div>
            </div>
        </div>

        @empty

        <div class="fs-4 text-muted text-center" role="alert">
            <div class="m-1">
                <svg  class="icon icon-tabler icon-tabler-alert-triangle text-danger" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path d="M12 9v4"></path>
                    <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"></path>
                    <path d="M12 16h.01"></path>
                 </svg>
            </div>
            <div class="m-1">
                I'm so sorry. No result found
            </div>
        </div>

        @endforelse

        @if($hasMore == true)
        <div class="text-center m-2">
            <a href="#" class="btn btn-blue" wire:click.prevent="loadMore()">Load More Data<a>
        </div>

        @endif

</div>
</div>
