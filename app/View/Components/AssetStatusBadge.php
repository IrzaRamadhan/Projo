<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AssetStatusBadge extends Component
{
    public string $type;
    public string $value;
    public string $size;

    /**
     * Create a new component instance.
     */
    public function __construct(string $type, string $value, string $size = 'fs-6')
    {
        $this->type = $type;
        $this->value = $value;
        $this->size = $size;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.asset-status-badge');
    }

    /**
     * Get badge class based on type and value
     */
    public function getBadgeClass(): string
    {
        $baseClass = 'badge';
        
        switch ($this->type) {
            case 'kategori':
                $badgeClass = $this->value === 'ti' ? 'badge-kategori-ti' : 'badge-kategori-non-ti';
                break;
            case 'kondisi':
                $badgeClass = "badge-kondisi-{$this->value}";
                break;
            case 'status':
                $badgeClass = "badge-status-{$this->value}";
                break;
            default:
                $badgeClass = 'bg-secondary';
        }

        return "{$baseClass} {$badgeClass} {$this->size}";
    }

    /**
     * Format display value
     */
    public function getDisplayValue(): string
    {
        if ($this->type === 'kategori') {
            return strtoupper($this->value);
        }
        
        return ucwords(str_replace('-', ' ', $this->value));
    }
}
