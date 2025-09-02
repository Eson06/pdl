<div>
    @section ('pageTitle',isset($pageTitle) ? $pageTitle : 'Booking Detail')

    @if(auth('web')->check())
    <ol class="breadcrumb fs-3 d-print-none" aria-label="breadcrumbs">
        <li class="breadcrumb-item active text-muted" aria-current="page">Booking Detail</a></li>
    </ol>
    @endif
    <hr>

    <div wire:loading>
        <div class="col-12 loading-page">
            <h1 class="">Loading<span class="animated-dots"></span></h1>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body">
           <div class="text-center col-12  m-0 p-0">
               <img src="{{ asset('images/header.png') }}" style="height: 150px">
           </div>

           <div class="h2 col-12 text-center my-0">
               PDL OksiMin
           </div>
           <div class="h4 col-12 text-center my-0">
             <i> Serbisyong Ganado!</i>
           </div>

            <div class="row">
                <div class="mb-2">
                        <div class="text-center m-2" >
                           <img src="{{ asset('storage/' . ($profile_picture ?? 'profile.png')) }}" alt="Profile Picture" style="width: 100px; height: 100px; object-fit: cover;">
                        </div>
                </div>
            </div>
              
                <div class="hr-text">PDL Information</div>

               <div class="row">
                   <div class="col-8">
                        <div class="mb-2">
                          PDL No. : <strong>{{$prison_number}} </strong>
                       </div>

                       <div class="mb-2">
                          Fullname : <strong>{{$firstname}} {{$middlename}} {{$lastname}} - {{$allias}}</strong>
                       </div>
                    </div>
                
                </div>
                   

                       <div class="row">

                        <div class="col-3">
                            <div class="mb-2">
                                Sex :  <strong>{{$sex}}</strong>
                            </div>
                             </div>
                             
                             <div class="col-3">
                                <div class="mb-2">
                                    Civil Status :  <strong>{{$civil_status}}</strong>
                                </div>
                                 </div>

                                 <div class="col-3">
                                    <div class="mb-2">
                                        Birthdate :  <strong>{{$birthdate}}</strong>
                                    </div>
                                     </div>

                                     <div class="col-3">
                                        <div class="mb-2">
                                           Age : <strong>{{ \Carbon\Carbon::parse($birthdate)->age }}</strong>
                                        </div>
                                         </div>
                       </div>

                       <div class="col-8">
                        <div class="mb-2">
                            Birth Place :  <strong>{{$birth_place}}</strong>
                        </div>
                         </div>

                         <div class="col-8">
                            <div class="mb-2">
                                Present Address :  <strong>{{$present_address}}</strong>
                            </div>
                             </div>
                             <div class="col-8">
                                <div class="mb-2">
                                    Permanent Address :  <strong>{{$permanent_address}}</strong>
                                </div>
                                 </div>

                                 <div class="row">

                                    <div class="col-2">
                                        <div class="mb-2">
                                            Height :  <strong>{{$height}}</strong>
                                        </div>
                                         </div>
                                         
                                         <div class="col-2">
                                            <div class="mb-2">
                                                Weight :  <strong>{{$weight}}</strong>
                                            </div>
                                             </div>
            
                                             <div class="col-2">
                                                <div class="mb-2">
                                                    Build :  <strong>{{$build}}</strong>
                                                </div>
                                                 </div>
            
                                                 <div class="col-2">
                                                    <div class="mb-2">
                                                        Eye : <strong>{{$eye}}</strong>
                                                    </div>
                                                     </div>

                                                     <div class="col-2">
                                                        <div class="mb-2">
                                                            Hair :  <strong>{{$hair}}</strong>
                                                        </div>
                                                         </div>
                    
                                                         <div class="col-2">
                                                            <div class="mb-2">
                                                                Complexion : <strong>{{ $complexion}}</strong>
                                                            </div>
                                                             </div>
                                   </div>
         
              
                                   <div class="row">
                                    <div class="col-6">
                                         <div class="mb-2">
                                            Nationality : <strong>{{$nationality}} </strong>
                                        </div>
                                    </div>

                                        <div class="col-6">
                                        <div class="mb-2">
                                            Acr Number : <strong>{{$acr_number}}</strong>
                                        </div>
                                     </div>
                                 </div>

                                 <div class="row">
                                    <div class="col-4">
                                         <div class="mb-2">
                                            Religion : <strong>{{$religion}} </strong>
                                        </div>
                                    </div>

                                        <div class="col-4">
                                        <div class="mb-2">
                                            Education : <strong>{{$education}}</strong>
                                        </div>
                                     </div>

                                     <div class="col-4">
                                        <div class="mb-2">
                                            Occupation : <strong>{{$occupation}}</strong>
                                        </div>
                                     </div>
                                 </div>

                                 <div class="row">
                                    <div class="col-12">
                                         <div class="mb-2">
                                            Bertillion Marks : <strong>{{$bertillion_marks}} </strong>
                                        </div>
                                    </div>
                                 </div>

                                 <div class="row">
                                    <div class="col-4">
                                         <div class="mb-2">
                                            Next Kin : <strong>{{$name_next_kin}} </strong>
                                        </div>
                                    </div>

                                        <div class="col-4">
                                        <div class="mb-2">
                                            Relationship : <strong>{{$relationship}}</strong>
                                        </div>
                                     </div>

                                     <div class="col-4">
                                        <div class="mb-2">
                                            Address : <strong>{{$address_next_kin}}</strong>
                                        </div>
                                     </div>
                                 </div>


                 <div class="hr-text">Attachment</div>
                 @if ($attachments->count())
                 <div class="row">
                     @foreach ($attachments as $attachment)
                         <div class="col-6 col-md-3 mb-3 text-center">
                             <img src="{{ asset('storage/' . $attachment->fileattachment) }}"
                                  class="img-thumbnail mb-2"
                                  style="width: 120px; height: 120px; object-fit: cover;">
                             <div class="text-truncate" title="{{ $attachment->filename }}">
                                 {{ $attachment->filename }}
                             </div>
                         </div>
                     @endforeach
                 </div>
             @else
                 <p class="text-muted">No attachments found.</p>
             @endif
             

                <div class="hr-text">Actions</div>
                <div class="row justify-content-center">
                    <div class="col-auto">
                      <a wire:click.prevent="openchangeprofile" class="btn btn-ghost-secondary active">
                        Upload Pictures
                      </a>
                    </div>

                    <div class="col-auto">
                        <a  href="#" wire:click.prevent="openaddattachment" class="btn btn-ghost-secondary active">
                            Upload Attachments 
                        </a>                        
                    </div>

                    <div class="col-auto">
                        <a href="{{ route('pdl.criminalrecord', $prison_number)}}" class="btn btn-ghost-danger active">
                           Criminal Record
                        </a>                        
                    </div>

                    <div class="col-auto">
                        <a href="{{ route('pdl.undertaking', $prison_number)}}" class="btn btn-ghost-danger active">
                           Undertaking
                        </a>                        
                    </div>
                  </div>
                  
        </div>
    </div>
   
    @include('livewire.pdl.modal.changeprofile')
    @include('livewire.pdl.modal.addattachment')
    @push('scripts')
    <script data-navigate-once>
        document.addEventListener('livewire:navigated', () => {


            Livewire.on('openchangeprofileModal', (event) => {
                $('#changeprofile').modal('show');
            });

            Livewire.on('closechangeprofileModal', (event) => {
                $('#changeprofile').modal('hide');
            });

            Livewire.on('openaddattachmentModal', (event) => {
                $('#addattachment').modal('show');
            });

            Livewire.on('closeaddattachmentModal', (event) => {
                $('#addattachment').modal('hide');
            });


        });

    </script>
        <script>
            window.addEventListener('reload-page', () => {
                location.reload();
            });
        </script>
    @endpush
</div>
