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
    public function __construct(string $type, string $value, string $size = '')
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
     * Get badge class based on type and value using template style
     */
    public function getBadgeClass(): string
    {
        $baseClass = 'badge';
        
        switch ($this->type) {
            case 'kategori':
                $badgeClass = $this->value === 'ti' ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary';
                break;
            case 'kondisi':
                $badgeClass = $this->getKondisiClass();
                break;
            case 'status':
                $badgeClass = $this->getStatusClass();
                break;
            default:
                $badgeClass = 'bg-secondary';
        }

        return "{$baseClass} {$badgeClass} {$this->size}";
    }

    /**
     * Get kondisi badge class
     */
    private function getKondisiClass(): string
    {
        return match($this->value) {
            'baik' => 'bg-success-subtle text-success',
            'rusak-ringan' => 'bg-warning-subtle text-warning',
            'rusak-berat' => 'bg-danger-subtle text-danger',
            default => 'bg-secondary-subtle text-secondary'
        };
    }

    /**
     * Get status badge class
     */
    private function getStatusClass(): string
    {
        return match($this->value) {
            'aktif' => 'bg-success-subtle text-success',
            'maintenance' => 'bg-warning-subtle text-warning',
            'end-of-life' => 'bg-danger-subtle text-danger',
            'akan-dihapus' => 'bg-dark-subtle text-dark',
            default => 'bg-secondary-subtle text-secondary'
        };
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
