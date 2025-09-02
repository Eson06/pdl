<?php

namespace App\Livewire\Pdl;

use App\Models\PdlInfo;
use Livewire\Component;

class Bookingform extends Component
{
    public $firstname,$middlename,$lastname,$reference,$reporting_agency,$address_ragency,$prison_number,$category,$allias,$present_address,$permanent_address,$sex,$civil_status,$age,$birthdate,$birth_place,$height,$weight,$build,$eye,$hair,$complexion,$nationality,$acr_number,$religion,$education,$occupation,$bertillion_marks,$name_next_kin,$relationship,$address_next_kin;

    public function resetInputBooking()
    {
        $this->reference = '';
        $this->reporting_agency = '';
        $this->address_ragency = '';
        $this->prison_number = '';
        $this->category = '';
        $this->allias = '';
        $this->present_address = '';
        $this->permanent_address = '';
        $this->sex = '';
        $this->civil_status = '';
        $this->birthdate = '';
        $this->birth_place = '';
        $this->height = '';
        $this->weight = '';
        $this->build = '';
        $this->eye = '';
        $this->hair = '';
        $this->complexion = '';
        $this->nationality = '';
        $this->acr_number = '';
        $this->religion = '';
        $this->education = '';
        $this->occupation = '';
        $this->bertillion_marks = '';
        $this->name_next_kin = '';
        $this->relationship = '';
        $this->address_next_kin = '';
        $this->firstname = '';
        $this->lastname = '';
        $this->middlename = '';
    }


    public function storeBooking() {
        $this->validate([

            'firstname' => "required",
            'middlename' =>  'required',
            'lastname' =>  'required',
            'reference' =>  'required',
            'reporting_agency' =>  'required',
            'address_ragency' =>  'required',
            'prison_number' =>  'required',
            'category' =>  'required',
            'allias' =>  'required',
            'present_address' =>  'required',
            'permanent_address' =>  'required',
            'sex' =>  'required',
            'civil_status' =>  'required',
            'birthdate' =>  'required',
            'birth_place' =>  'required',
            'height' =>  'required',
            'weight' =>  'required',
            'build' =>  'required',
            'eye' =>  'required',
            'hair' =>  'required',
            'complexion' =>  'required',
            'nationality' =>  'required',
            'acr_number' =>  'required',
            'religion' =>  'required',
            'education' =>  'required',
            'occupation' =>  'required',
            'bertillion_marks' =>  'required',
            'name_next_kin' =>  'required',
            'relationship' =>  'required',
            'address_next_kin' =>  'required',

        ], [
            'required' => 'This field is required.',
        ]);
        $newbooking = new PdlInfo();
        $newbooking['firstname'] = $this->firstname;
        $newbooking['lastname'] = $this->lastname;
        $newbooking['middlename'] = $this->middlename;
        $newbooking['reference'] = $this->reference;
        $newbooking['reporting_agency'] = $this->reporting_agency;
        $newbooking['address_ragency'] = $this->address_ragency;
        $newbooking['prison_number'] = $this->prison_number;
        $newbooking['category'] = $this->category;
        $newbooking['allias'] = $this->allias;
        $newbooking['present_address'] = $this->present_address;
        $newbooking['permanent_address'] = $this->permanent_address;
        $newbooking['sex'] = $this->sex;
        $newbooking['civil_status'] = $this->civil_status;
        $newbooking['birthdate'] = $this->birthdate;
        $newbooking['birth_place'] = $this->birth_place;
        $newbooking['height'] = $this->height;
        $newbooking['weight'] = $this->weight;
        $newbooking['build'] = $this->build;
        $newbooking['eye'] = $this->eye;
        $newbooking['hair'] = $this->hair;
        $newbooking['complexion'] = $this->complexion;
        $newbooking['nationality'] = $this->nationality;
        $newbooking['acr_number'] = $this->acr_number;
        $newbooking['religion'] = $this->religion;
        $newbooking['education'] = $this->education;
        $newbooking['occupation'] = $this->occupation;
        $newbooking['bertillion_marks'] = $this->bertillion_marks;
        $newbooking['name_next_kin'] = $this->name_next_kin;
        $newbooking['relationship'] = $this->relationship;
        $newbooking['address_next_kin'] = $this->address_next_kin;


        $success = $newbooking->save();
        if ($success) {
            $this->showToastr('PDL Booking Success.','success');
            $this->resetInputBooking();
        }
        else {
            $this->showToastr('Unable to save Booking. Please contact System Administrator.','error');
        }
    }



    
    public function showToastr($message, $type) {
        return $this->dispatch('showToastr',   message: $message, type: $type);
    }

    public function render()
    {
        return view('livewire.pdl.bookingform');
    }
}
