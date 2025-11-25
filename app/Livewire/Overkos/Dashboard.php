<?php

namespace App\Livewire\Overkos;

use App\Helper\FrontendHelper;
use App\Models\Report;
use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Kos - Dashboard')]
class Dashboard extends Component
{
    use FrontendHelper;
    public function clearReport($id) 
    {
        try {
            Report::where('id','=',$id)->delete();
            session()->flash('success','Berhasil menghapus report.');
            return;

        } catch(\Exception $error) {
            session()->flash('error',$error->getMessage());
            return;
        }
    }
    public function render()
    {
        $reports = Report::whereHas('bangunan', function ($query) {
            $query->where('id_user', auth()->user()->id);  // Menyesuaikan dengan user yang sedang login
        })->get();
        return view('livewire.overkos.dashboard',[
            'reports' => $reports
        ]);
    }
}
