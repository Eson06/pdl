<?php

namespace App\Livewire\Pdl;

use App\Models\pdl_attachment;
use App\Models\PdlInfo;
use Livewire\Component;
use Livewire\WithFileUploads;

class Bookingdetail extends Component
{
    use WithFileUploads;
    public $bookingId,$id;
    public $viewPdlInfo;
    public $prison_number,$firstname,$middlename,$lastname,$allias,$sex,$birthdate,$civil_status,$birth_place,$permanent_address,$present_address;
    public $height,$weight,$build,$eye,$hair,$complexion,$nationality,$acr_number,$education,$religion,$occupation,$profile_picture;
    public $bertillion_marks,$name_next_kin,$relationship,$address_next_kin;
    public $booking,$filename,$file,$prisonid;
    public $fileattachment, $pdl_id;
    public $fileattachments = [];
    public $attachments = [];

    protected $rules = [
        'profile_picture' => 'image|max:2048',
    ];

    public function updatePicture()
{
    $this->validate([
        'profile_picture' => 'required|image|max:2048',
    ], [
        'required' => 'This field is required.',
    ]);

    $booking = PdlInfo::find($this->pdl_id);

    if (!$booking) {
        $this->showToastr('Booking not found.', 'error');
        return;
    }

    $path = $this->profile_picture->store('profile_pictures', 'public');

    $booking->profile_picture = $path;

    $success = $booking->save();

    if ($success) {
        $this->showToastr('PDL Booking Updated.', 'success');
        return redirect()->route('pdl.bookingdetail', ['prison_number' => $this->prison_number]);
    } else {
        $this->showToastr('Unable to update Booking. Please contact System Administrator.', 'error');
    }
}

public function storeattachment()
{
    $this->validate([
        'filename' => 'required|string|max:255',
        'fileattachments.*' => 'required|image|max:2048',
    ], [
        'required' => 'This field is required.',
        'fileattachments.*.image' => 'Each file must be an image.',
        'fileattachments.*.max' => 'Each image must not exceed 2MB.',
    ]);

    foreach ($this->fileattachments as $image) {
        $path = $image->store('attachments', 'public');

        $booking = new pdl_attachment();
        $booking->fileattachment = $path;
        $booking->filename = $this->filename;
        $booking->pdl_id = $this->pdl_id;
        $booking->save();
    }

    $this->showToastr('Files uploaded successfully.', 'success');
    $this->reset(['fileattachments', 'filename']);
}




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

    public function openchangeprofile() {
        $this->dispatch('openchangeprofileModal');
    }

    public function openaddattachment() {
        $this->dispatch('openaddattachmentModal');
    }
    
    public function showToastr($message, $type) {
        return $this->dispatch('showToastr',   message: $message, type: $type);
    }
    
    public function render()
    {
        return view('livewire.pdl.bookingdetail');
    }
}
