<?php

namespace App\Livewire\Monitoring;

use App\Models\PdlInfo;
use Livewire\Attributes\On;
use Livewire\WithFileUploads;
use Livewire\Component;

class Masterlist extends Component
{
    use WithFileUploads;
    public $hasMore,$limitPerPage,$count,$Search;
    public $undertaking_date,$undertaking_entry,$undertaking_remarks,$undertaking_attachment,$prison_number;
    
    public $bookingId, $pdlinfo;

    public function mount() {
        $this->count = 0;
        $this->limitPerPage = 10;
        $this->Search = null;
        $this->PdlList();
    }

    #[On('reset-pdl-list')]
    public function PdlList() {
        $this->count = PdlInfo::latest('updated_at')
        ->where('lastname', 'like',  '%'.$this->Search.'%')
        ->orwhere('firstname', 'like',  '%'.$this->Search.'%')
        ->orwhere('middlename', 'like',  '%'.$this->Search.'%')
        ->orwhere('prison_number', 'like',  '%'.$this->Search.'%')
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
            $this->PdlList();
        }
    }

    public function updatedSearch() {
        $this->limitPerPage = 10;
        $this->PdlList();

    }

    
    public function render()
    {
        $pdlinfos = PdlInfo::latest('updated_at')
        ->where('lastname', 'like',  '%'.$this->Search.'%')
        ->orwhere('firstname', 'like',  '%'.$this->Search.'%')
        ->orwhere('middlename', 'like',  '%'.$this->Search.'%')
        ->orwhere('prison_number', 'like',  '%'.$this->Search.'%')
        ->get()
        ->take($this->limitPerPage);
        return view('livewire.monitoring.masterlist', [
            'pdlinfos' => $pdlinfos,
        ]);
    }
}
