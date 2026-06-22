<?php

namespace NovinTech\AdminBuilder\Components\Ui;

use Illuminate\View\Component;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Pagination Component - Reusable pagination controls.
 *
 * @package App\View\Components\Panel\Ui
 */
class Pagination extends Component
{
    /**
     * Paginator instance.
     *
     * @var LengthAwarePaginator
     */
    public LengthAwarePaginator $paginator;

    /**
     * Create a new pagination component instance.
     *
     * @param LengthAwarePaginator $paginator
     */
    public function __construct(LengthAwarePaginator $paginator)
    {
        $this->paginator = $paginator;
    }

    /**
     * Get the view for the component.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        return view('core::components.ui.pagination');
    }
}
