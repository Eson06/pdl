<div>
    @section ('pageTitle',isset($pageTitle) ? $pageTitle : 'Booking Form')

    <ol class="breadcrumb fs-3" aria-label="breadcrumbs">
        <li class="breadcrumb-item active text-muted" aria-current="page">Booking Form</a></li>
    </ol>

    <div wire:loading>
        <div class="col-12 loading-page">
            <h1 class="">Loading<span class="animated-dots"></span></h1>
        </div>
    </div>



<form class="modal-content" method="POST"  wire:submit.prevent='storeBooking()'>

    <div class="hr-text">Personal Information</div>

    <div class="row">
        <div class="col-2 col-sm-12 col-md-2 col-lg-2">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('reference') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="reference">
                <label for="floating-input">Reference</label>
                @error('reference')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="col-3 col-sm-12 col-md-3 col-lg-3">
            <div class="form-floating mb-3">
                <select class="form-control @error('reporting_agency') is-invalid @enderror" id="floating-select" wire:model="reporting_agency">
                    <option value="">---SELECT---</option>
                    <option value="PROVINCIAL JAIL BRANCH I (MAMBURAO)">PROVINCIAL JAIL BRANCH I (MAMBURAO)</option>
                    <option value="PROVINCIAL JAIL BRANCH II (SAN JOSE)">PROVINCIAL JAIL BRANCH II (SAN JOSE)</option>
                </select>
                <label for="floating-select">Reporting Agency</label>
                @error('reporting_agency')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        
        <div class="col-3 col-sm-12 col-md-3 col-lg-3">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('address_ragency') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="address_ragency">
                <label for="floating-input">Address of Reporting Agency</label>
                @error('address_ragency')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="col-2 col-sm-12 col-md-2 col-lg-2">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('prison_number') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="prison_number">
                <label for="floating-input">Prison Number</label>
                @error('prison_number')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="col-2 col-sm-12 col-md-2 col-lg-2">
            <div class="form-floating mb-3">
                <select class="form-control @error('category') is-invalid @enderror" id="floating-select" wire:model="category">
                    <option value="">---SELECT---</option>
                    <option value="AWAITING FINAL JUDGEMENT">AWAITING FINAL JUDGEMENT</option>
                    <option value="AWAITING TRIAL">AWAITING TRIAL</option>
                    <option value="SAFEKEEPING">SAFEKEEPING</option>
                    <option value="UNDER INVESTIGATION">UNDER INVESTIGATION</option>
                </select>
                <label for="floating-select">Category</label>
                @error('category')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
    </div>

    <div class="row">
        <div class="col-3 col-sm-12 col-md-3 col-lg-3">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('lastname') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="lastname">
                <label for="floating-input">Last Name</label>
                @error('lastname')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="col-3 col-sm-12 col-md-3 col-lg-3">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('firstname') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="firstname">
                <label for="floating-input">First Name</label>
                @error('firstname')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="col-3 col-sm-12 col-md-3 col-lg-3">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('middlename') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="middlename">
                <label for="floating-input">Middle Name</label>
                @error('middlename')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="col-3 col-sm-12 col-md-3 col-lg-3">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('allias') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="allias">
                <label for="floating-input">Allias/Nickname</label>
                @error('allias')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
        <div class="form-floating mb-3">
            <input type="text" class="form-control @error('present_address') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="present_address">
            <label for="floating-input">Present Address</label>
            @error('present_address')
            <p class="text-danger text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    </div>

    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
        <div class="form-floating mb-3">
            <input type="text" class="form-control @error('permanent_address') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="permanent_address">
            <label for="floating-input">Permanent Address</label>
            @error('permanent_address')
            <p class="text-danger text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    </div>

    <div class="row">
        <div class="col-1 col-sm-12 col-md-1 col-lg-1">
            <div class="form-floating mb-3">
                <select class="form-control @error('sex') is-invalid @enderror" id="floating-select" wire:model="sex">
                    <option value="">-SELECT-</option>
                    <option value="MALE">MALE</option>
                    <option value="FEMALE">FEMALE</option>
                </select>
                <label for="floating-select">Sex</label>
                @error('sex')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="col-2 col-sm-12 col-md-2 col-lg-2">
            <div class="form-floating mb-3">
                <select class="form-control @error('civil_status') is-invalid @enderror" id="floating-select" wire:model="civil_status">
                    <option value="">---SELECT---</option>
                    <option value="Single">Single</option>
                    <option value="Married">Married</option>
                    <option value="Widowed">Widowed</option>
                    <option value="Divorced">Divorced</option>
                    <option value="Separated">Separated</option>
                </select>
                <label for="floating-select">Civil Status</label>
                @error('civil_status')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        
        <div class="col-3 col-sm-12 col-md-3 col-lg-3">
            <div class="form-floating mb-3">
                <input type="date" class="form-control @error('birthdate') is-invalid @enderror" id="birthdate" maxlength="250" autocomplete="off" wire:model="birthdate">
                <label for="birthdate">Birthdate</label>
                @error('birthdate')
                    <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        
        <div class="col-1 col-sm-12 col-md-1 col-lg-1">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('age') is-invalid @enderror" id="age" maxlength="250" autocomplete="off" readonly>
                <label for="Age">Age</label>
            </div>
        </div>

        <div class="col-5 col-sm-12 col-md-5 col-lg-5">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('birth_place') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="birth_place">
                <label for="floating-input">Birth Place</label>
                @error('birth_place')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-2 col-sm-12 col-md-2 col-lg-2">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('height') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="height">
                <label for="floating-input">Height</label>
                @error('height')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="col-2 col-sm-12 col-md-2 col-lg-2">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('weight') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="weight">
                <label for="floating-input">Weight</label>
                @error('weight')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        
        <div class="col-2 col-sm-12 col-md-2 col-lg-2">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('build') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="build">
                <label for="floating-input">Build</label>
                @error('build')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="col-2 col-sm-12 col-md-2 col-lg-2">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('eye') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="eye">
                <label for="floating-input">Eyes</label>
                @error('eye')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="col-2 col-sm-12 col-md-2 col-lg-2">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('hair') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="hair">
                <label for="floating-input">Hair</label>
                @error('hair')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="col-2 col-sm-12 col-md-2 col-lg-2">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('complexion') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="complexion">
                <label for="floating-input">Complexion</label>
                @error('complexion')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-2 col-sm-12 col-md-2 col-lg-2">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('nationality') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="nationality">
                <label for="floating-input">Nationality</label>
                @error('nationality')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="col-2 col-sm-12 col-md-2 col-lg-2">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('acr_number') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="acr_number">
                <label for="floating-input">ACR Number(if any)</label>
                @error('acr_number')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        
        <div class="col-2 col-sm-12 col-md-2 col-lg-2">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('religion') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="religion">
                <label for="floating-input">Religion</label>
                @error('religion')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="col-4 col-sm-12 col-md-4 col-lg-4">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('education') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="education">
                <label for="floating-input">Education</label>
                @error('education')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="col-2 col-sm-12 col-md-2 col-lg-2">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('occupation') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="occupation">
                <label for="floating-input">Occupation</label>
                @error('occupation')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
        <div class="form-floating mb-3">
            <input type="text" class="form-control @error('bertillion_marks') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="bertillion_marks">
            <label for="floating-input">Bertillion Marks</label>
            @error('bertillion_marks')
            <p class="text-danger text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    </div>
    <div class="row">
        <div class="col-4 col-sm-12 col-md-4 col-lg-4">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('name_next_kin') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="name_next_kin">
                <label for="floating-input">Name of Next Kin</label>
                @error('name_next_kin')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="col-2 col-sm-12 col-md-2 col-lg-2">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('relationship') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="relationship">
                <label for="floating-input">Relationship</label>
                @error('relationship')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        
        <div class="col-6 col-sm-12 col-md-6 col-lg-6">
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('address_next_kin') is-invalid @enderror" id="floating-input"  maxlength="250"  autocomplete="off" oninput="this.value = this.value.toUpperCase()" wire:model="address_next_kin">
                <label for="floating-input">Address of Next Kin</label>
                @error('address_next_kin')
                <p class="text-danger text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-6 text-end">
            <button type="submit" class="btn btn-success" wire:loading.attr="disabled">Submit</button>
        </div>
        <div class="col-6 text-start">
            <button type="button" class="btn btn-secondary" wire:click.prevent="resetInputBooking()">Clear</button>
        </div>
    </div>
    
    
</form>

<script>
    // JavaScript to calculate the age dynamically based on the birthdate input
    document.getElementById('birthdate').addEventListener('input', function() {
        const birthdate = new Date(this.value);
        const age = new Date().getFullYear() - birthdate.getFullYear();
        const month = new Date().getMonth();
        if (new Date().getMonth() < birthdate.getMonth() || (month === birthdate.getMonth() && new Date().getDate() < birthdate.getDate())) {
            age--; // Subtract 1 if the birthday hasn't occurred yet this year
        }
        document.getElementById('age').value = age;
    });
</script>
</div>