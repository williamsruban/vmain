<?php

namespace App\View\Components;

use Illuminate\View\Component;

class PageOpen extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public $title;
    public $description;
    public $image;
    public $url;
    public function __construct($title,$description, $image, $url)
    {
        $this->title = $title;
        $this->description = $description ?? '';
        $this->image = $image;
        $this->url = $url;
        // $this->description=$description;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.page-open');
    }
}
