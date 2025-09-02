<?php

namespace App\Livewire\Pdl;

use App\Models\criminal_record;
use Livewire\Attributes\On;
use Livewire\WithFileUploads;
use App\Models\PdlInfo;
use Livewire\Component;


class Criminalrecord extends Component
{
    use WithFileUploads;
    public $hasMore,$limitPerPage,$count,$Search;
    public $pdl_id, $prison_number,$firstname,$middlename,$lastname,$allias,$sex,$birthdate,$civil_status,$birth_place,$permanent_address,$present_address;
    public $height,$weight,$build,$eye,$hair,$complexion,$nationality,$acr_number,$education,$religion,$occupation,$profile_picture;
    public $bertillion_marks,$name_next_kin,$relationship,$address_next_kin,$attachments,$viewPdlInfo;
    public $Date,$CrimeDescription,$TrialCourt,$Sentenced,$Confinement,$Status,$attachment;
    

    #[On('reset-pdl-list')]
    public function CRecordList() {
        $this->count = criminal_record::latest('updated_at')
        ->where('pdl_id', 'like',  '%'.$this->Search.'%')
        ->orwhere('CrimeDescription', 'like',  '%'.$this->Search.'%')
        ->orwhere('TrialCourt', 'like',  '%'.$this->Search.'%')
        ->orwhere('Sentenced', 'like',  '%'.$this->Search.'%')
        ->orwhere('Confinement', 'like',  '%'.$this->Search.'%')
        ->orwhere('Status', 'like',  '%'.$this->Search.'%')
        ->count();
        if($this->count > $this->limitPerPage) {
            if($this->count > 10) {
                $this->hasMore = true;
            }
            else {
                $this->limitPerPage = $this->count;
            }
        }
        else {
            $this->hasMore = false;
            $this->limitPerPage = $this->count;
        }
    }

    #[On('load-more')]
    public function loadMore()
    {
        if($this->hasMore == true) {
            $this->limitPerPage = $this->limitPerPage + 10;
            $this->CRecordList();
        }
    }

    public function updatedSearch() {
        $this->limitPerPage = 10;
        $this->CRecordList();

    }
 

    public function mount($prison_number) {

        $this->count = 0;
        $this->limitPerPage = 10;
        $this->Search = null;
        $this->CRecordList();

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

    public function resetInputcrime()
    {
        $this->Date = '';
        $this->CrimeDescription = '';
        $this->TrialCourt = '';
        $this->Sentenced = '';
        $this->Confinement = '';
        $this->Status = '';
        $this->attachment = null;
    }

    public function addcrimerecord() {
        $this->validate([

            'Date' => "required",
            'CrimeDescription' =>  'required',
            'TrialCourt' =>  'required',
            'Sentenced' =>  'required',
            'Confinement' =>  'required',
            'Status' =>  'required',

        ], [
            'required' => 'This field is required.',
        ]);
        $newbooking = new criminal_record();
        $newbooking['Date'] = $this->Date;
        $newbooking['CrimeDescription'] = $this->CrimeDescription;
        $newbooking['TrialCourt'] = $this->TrialCourt;
        $newbooking['Sentenced'] = $this->Sentenced;
        $newbooking['Confinement'] = $this->Confinement;
        $newbooking['Status'] = $this->Status;
        $newbooking->pdl_id = $this->prison_number;
        $newbooking['attachment'] = $this->attachment;
        $success = $newbooking->save();
        if ($success) {
            $this->showToastr('PDL Booking Success.','success');
            $this->resetInputcrime();
        }
        else {
            $this->showToastr('Unable to save Booking. Please contact System Administrator.','error');
        }
    }



        public function criminalrecordmodal() {
        $this->dispatch('opencriminalrecordModal');
        }
    
        public function showToastr($message, $type) {
            return $this->dispatch('showToastr',   message: $message, type: $type);
        }

    public function render()
    {
        $criminal_records = criminal_record::latest('updated_at')
        ->where('pdl_id', 'like',  '%'.$this->Search.'%')
        ->orwhere('CrimeDescription', 'like',  '%'.$this->Search.'%')
        ->orwhere('TrialCourt', 'like',  '%'.$this->Search.'%')
        ->orwhere('Sentenced', 'like',  '%'.$this->Search.'%')
        ->orwhere('Confinement', 'like',  '%'.$this->Search.'%')
        ->orwhere('Status', 'like',  '%'.$this->Search.'%')
        ->get()
        ->take($this->limitPerPage);
        return view('livewire.pdl.criminalrecord', [
            'criminal_records' => $criminal_records,
        ]);
    }
}
