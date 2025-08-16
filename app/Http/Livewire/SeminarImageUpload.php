<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Seminar;

class SeminarImageUpload extends Component
{
    use WithFileUploads;

    public $seminarId; // This represents the 'id' primary key of the seminar
    public $image;
    public $existingImage;

    protected $rules = [
        'image' => 'nullable|image|max:2048', // max 2MB
    ];

    public function mount($seminarId = null)
    {
        $this->seminarId = $seminarId;
        if ($seminarId) {
            $seminar = Seminar::where('id', $seminarId)->first();
            if ($seminar) {
                $this->existingImage = $seminar->image;
            }
        }
    }

    public function updatedImage()
    {
        $this->validate();
    }

    public function saveImage()
    {
        $this->validate();

        if (!$this->seminarId) {
            session()->flash('error', 'Seminar ID is missing.');
            return;
        }

        $seminar = Seminar::where('id', $this->seminarId)->first();

        if (!$seminar) {
            session()->flash('error', 'Seminar not found.');
            return;
        }

        if ($this->image) {
            $imagePath = $this->image->store('seminars', 'public');
            $seminar->image = $imagePath;
            $seminar->save();
            $this->existingImage = $imagePath;
            $this->image = null;
            session()->flash('success', 'Image uploaded successfully.');
        }
    }

    public function render()
    {
        return view('livewire.seminar-image-upload');
    }

}
