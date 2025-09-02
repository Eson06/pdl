<div>
    @section ('pageTitle',isset($pageTitle) ? $pageTitle : 'Master List')

    <ol class="breadcrumb fs-3" aria-label="breadcrumbs">

        <li class="breadcrumb-item active text-muted" aria-current="page">Master List</li>
    </ol>

    <div class="hr-text">Master List</div>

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
        <div class="mb-3">
            <button class="btn btn-primary" onclick="printTable()">🖨 Print</button>
        </div>
        
        <div id="printArea" class="table-responsive">
            <div class="text-center col-12  m-0 p-0">
                <img src="{{ asset('images/header.png') }}" style="height: 150px">
            </div>
            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>Prison No.</th>
                        <th>Full Name</th>
                        <th>Alias</th>
                        <th>Sex</th>
                        <th>Civil Status</th>
                        <th>Birthdate</th>
                        <th>Age</th>
                        <th>Reporting Agency</th>
                        <th>Permanent Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pdlinfos as $index => $pdlinfo)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $pdlinfo->prison_number }}</td>
                            <td>
                                {{ $pdlinfo->firstname }}
                                {{ $pdlinfo->middlename ? substr($pdlinfo->middlename, 0, 1) . '.' : '' }}
                                {{ $pdlinfo->lastname }}
                            </td>
                            <td>{{ $pdlinfo->allias }}</td>
                            <td>{{ $pdlinfo->sex }}</td>
                            <td>{{ $pdlinfo->civil_status }}</td>
                            <td>{{ \Carbon\Carbon::parse($pdlinfo->birthdate)->format('M d, Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($pdlinfo->birthdate)->age }}</td>
                            <td>{{ $pdlinfo->reporting_agency }}</td>
                            <td>{{ $pdlinfo->permanent_address }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted">No records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <style>
        /* Print Settings */
        @media print {
            body * {
                visibility: hidden;
            }
            #printArea, #printArea * {
                visibility: visible;
            }
            #printArea {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            @page {
                size: A4 landscape; /* 👈 force horizontal orientation */
                margin: 10mm;
            }
        }
        </style>
        
        <script>
        function printTable() {
            window.print();
        }
        </script>
        
        

</div>
</div>
