<?php

namespace App\Exports;

use App\Models\Property;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PropertiesExport implements FromView, WithTitle, ShouldAutoSize
{
    protected $status;
    protected $type;

    public function __construct($status = null, $type = null)
    {
        $this->status = $status;
        $this->type = $type;
    }

    public function view(): View
    {
        $query = Property::query();

        if ($this->status) {
            $query->where('status', $this->status);
        }

        if ($this->type) {
            $query->where('type', $this->type);
        }

        $properties = $query->latest()->get();

        return view('exports.properties', compact('properties'));
    }

    public function title(): string
    {
        return 'Properties Report';
    }
}
