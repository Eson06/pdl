<?php

namespace App\Livewire\Pdl;

use App\Models\PdlInfo;
use App\Models\undertaking as ModelsUndertaking;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithFileUploads;

class Undertaking extends Component
{
    use WithFileUploads;
    public $remarks,$date,$entry;
    public $hasMore,$limitPerPage,$count,$Search;
    public $pdl_id, $prison_number,$firstname,$middlename,$lastname,$allias,$sex,$birthdate,$civil_status,$birth_place,$permanent_address,$present_address;
    public $height,$weight,$build,$eye,$hair,$complexion,$nationality,$acr_number,$education,$religion,$occupation,$profile_picture;
    public $bertillion_marks,$name_next_kin,$relationship,$address_next_kin,$attachments,$viewPdlInfo;
    public $Date,$CrimeDescription,$TrialCourt,$Sentenced,$Confinement,$Status,$attachment;
  

    public function mount($prison_number) {
        $Check = PdlInfo::where('prison_number', $prison_number)->get()->first();
        if($Check) {
            $this->pdl_id = $Check->id;
            $this->profile_picture = $Check->profile_picture;
            $this->prison_number = $Check->prison_number;
            $this->firstname = $Check->firstname;
            $this->middlename = $Check->middlename;
            $this->lastname = $Check->lastname;
            $this->allias = $Check->allias;
            $this->sex = $Check->sex;
            $this->civil_status = $Check->civil_status;
            $this->birthdate = $Check->birthdate;
            $this->birth_place = $Check->birth_place;
            $this->permanent_address = $Check->permanent_address;
            $this->present_address = $Check->present_address;
            $this->height = $Check->height;
            $this->weight = $Check->weight;
            $this->build = $Check->build;
            $this->eye = $Check->eye;
            $this->hair = $Check->hair;
            $this->complexion = $Check->complexion;
            $this->nationality = $Check->nationality;
            $this->acr_number = $Check->acr_number;
            $this->religion = $Check->religion;
            $this->education = $Check->education;
            $this->occupation = $Check->occupation;
            $this->bertillion_marks = $Check->bertillion_marks;
            $this->name_next_kin = $Check->name_next_kin;
            $this->relationship = $Check->relationship;
            $this->address_next_kin = $Check->address_next_kin;
            $this->attachments = $Check->attachments;
            $this->viewPdlInfo = $Check;
        }
        else {
            return 404;
        }
    }

    public function adduntertakingrecord() {
        $this->validate([

            'date' => "required",
            'remarks' =>  'required',
            'entry' =>  'required',

        ], [
            'required' => 'This field is required.',
        ]);
        $newbooking = new ModelsUndertaking();
        $newbooking['date'] = $this->date;
        $newbooking['entry'] = $this->entry;
        $newbooking['remarks'] = $this->remarks;
        $newbooking['prison_number'] = $this->prison_number;
        $success = $newbooking->save();
        if ($success) {
            $this->showToastr('PDL Booking Success.','success');
            $this->resetInput();
        }
        else {
            $this->showToastr('Unable to save Booking. Please contact System Administrator.','error');
        }
    }

    public function resetInput()
    {
        $this->date = null;
        $this->entry = null;
        $this->remarks = null;
    }
    

    public function undertakingrecordmodal() {
        $this->dispatch('openundertakingrecordModal');
        }

    public function showToastr($message, $type) {
        return $this->dispatch('showToastr',   message: $message, type: $type);
    }

    public function render()
    {
        $undertakings = ModelsUndertaking::latest('updated_at')->get();

        return view('livewire.pdl.undertaking', [
            'undertakings' => $undertakings,
        ]);
    }
    
}
