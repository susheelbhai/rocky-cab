<?php

namespace App\Livewire;

use App\Models\Webpages\UserQuery as ModelsUserQuery;
use Livewire\Component;
use Livewire\WithPagination;

class UserQuery extends Component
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
        $data = ModelsUserQuery::where(function ($query) {
            $this->query($query);
        })
            ->latest('id')
            ->paginate(12);

        return view('livewire.user-query', compact('data'));
    }

    public function query($query)
    {

        if ($this->input != '') {
            $query
                ->where(function ($q) {
                    $q->where('phone', 'like', '%'.$this->input.'%')
                        ->orWhere('name', 'like', '%'.$this->input.'%')
                        ->orWhere('email', 'like', '%'.$this->input.'%')
                        ->orWhere('subject', 'like', '%'.$this->input.'%');
                });
        }
    }
}
