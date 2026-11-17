<?php

namespace App\Livewire;

use App\Models\Webpages\Newsletter as ModelsNewsletter;
use Livewire\Component;
use Livewire\WithPagination;

class Newsletter extends Component
{
    use WithPagination;

    /** @var string Livewire pagination view: use Tailwind markup (admin has no Bootstrap CSS). */
    protected $paginationTheme = 'tailwind';

    public $input;

    public function updatedInput($input)
    {
        $this->input = $input;
    }

    public function render()
    {
        $data = ModelsNewsletter::where(function ($query) {
            $this->query($query);
        })
            ->latest('id')
            ->paginate(12);

        return view('livewire.newsletter', compact('data'));
    }

    public function query($query)
    {
        if ($this->input != '') {
            $query
                ->where(function ($q) {
                    $q->where('email', 'like', '%'.$this->input.'%');
                });
        }
    }
}
