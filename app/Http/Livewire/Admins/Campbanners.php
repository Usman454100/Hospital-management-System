<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\campbanner;
use Livewire\WithFileUploads;
class Campbanners extends Component
{
    use WithFileUploads;// For photo upload
    public $banners, $title, $description, $image, $is_active = 1, $order, $start_time, $end_time, $banner_id;
    public $editMode = false,$check = false;
    public function mount()
    {
        $this->banners = campbanner::all();
        $this->start_time = now()->format('Y-m-d\TH:i');
        $this->end_time = now()->format('Y-m-d\TH:i');
        $this->checkExpiredBanners();
    }
   public function save()
{
    $this->validate([
        'title' => 'required',
        'description' => 'required',
        'image' => 'required|image|max:2048', // Add max size for safety
        'order' => 'integer|required',
        'start_time' => 'nullable|date',
        'end_time' => 'nullable|date|after_or_equal:start_time',
    ]);

    // Store the image in the "public/uploads" directory
    $fileName = 'image_' . time() . '.' . $this->image->getClientOriginalExtension();
    $imagePath = $this->image->storeAs('uploads', $fileName, 'public');

    // Save to database
    campbanner::create([
        'title' => $this->title,
        'description' => $this->description,
        'image' => $fileName, // Store only the filename
        'is_active' => $this->is_active,
        'order' => $this->order,
        'start_time' => $this->start_time,
        'end_time' => $this->end_time,
    ]);

    session()->flash('message', 'Banner Created Successfully!');
    $this->mount();
    $this->resetform();
    $this->checktfalse();
}

    public function resetform()
    {
        $this->reset(['title', 'description', 'image', 'is_active', 'order', 'start_time', 'end_time']);
    }
    public function edit($id)
    {
        $this->checktrue();
        $banner = campbanner::findOrFail($id);
        $this->banner_id = $id;
        $this->title = $banner->title;
        $this->description = $banner->description;
        $this->image = $banner->image;
        $this->is_active = $banner->is_active;
        $this->order = $banner->order;
        $this->start_time = $banner->start_time;
        $this->end_time = $banner->end_time;
        $this->editMode = true;
    }

    public function update()
    {
        $banner = campbanner::findOrFail($this->banner_id);
        
        if ($this->image instanceof \Illuminate\Http\UploadedFile) {
            $imagePath = $this->image->store('banners', 'public');
        } else {
            $imagePath = $banner->image;
        }
        $banner->update([
            'title' => $this->title,
            'description' => $this->description,
            'image' => $imagePath,
            'is_active' => true,
            'order' => $this->order,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
        ]);
        session()->flash('message', 'Banner Updated Successfully!');
        $this->resetform();
        $this->mount();
        $this->editMode = false;
        $this->checktfalse();
    }
    public function delete($id)
    {
        campbanner::findOrFail($id)->delete();
        session()->flash('message', 'Banner Deleted Successfully!');
        $this->mount();
    }
    public function toggleStatus($id)
    {
        $status = campbanner::find($id);
        $status->update(['is_active' => !$status->is_active]);
        session()->flash('message','Status ' . ($status->is_active ? ' Activated' : ' Deactivated') . ' Successfully.');
        $this->mount();
    }
    public function checktrue()
    {
        $this->check = true;
    }
    public function checktfalse()
    {
        $this->check = false;
    }
    public function checkExpiredBanners()
    {
        campbanner::where('end_time', '<' ,now())
        ->where('is_active', 1)
        ->update(['is_active' => 0]);
    }
    public function render()
    {
        $this->checkExpiredBanners();
        return view('livewire.admins.campbanners')->layout('admins.layouts.app');
    }
}
