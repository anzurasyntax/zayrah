<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class DealOfDay extends Model
{
    protected $fillable = [
        'product_id',
        'title',
        'description',
        'original_price',
        'deal_price',
        'discount_percentage',
        'deal_date',
        'start_time',
        'end_time',
        'max_quantity',
        'sold_quantity',
        'is_active',
        'image'
    ];

    protected $casts = [
        'deal_date' => 'date',
        'is_active' => 'boolean',
        'original_price' => 'decimal:2',
        'deal_price' => 'decimal:2'
    ];

    /**
     * Get start time attribute
     */
    public function getStartTimeAttribute($value)
    {
        return Carbon::createFromFormat('H:i:s', $value);
    }

    /**
     * Get end time attribute
     */
    public function getEndTimeAttribute($value)
    {
        return Carbon::createFromFormat('H:i:s', $value);
    }

    /**
     * Get the product associated with the deal
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the deal image URL
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        
        // Fallback to product image if no deal image
        return $this->product && $this->product->image_url ? $this->product->image_url : asset('images/deal-placeholder.jpg');
    }

    /**
     * Scope for active deals
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for today's deals
     */
    public function scopeToday($query)
    {
        return $query->whereDate('deal_date', today());
    }

    /**
     * Scope for upcoming deals
     */
    public function scopeUpcoming($query)
    {
        return $query->whereDate('deal_date', '>', today());
    }

    /**
     * Scope for past deals
     */
    public function scopePast($query)
    {
        return $query->whereDate('deal_date', '<', today());
    }

    /**
     * Scope for currently running deals
     */
    public function scopeRunning($query)
    {
        $currentTime = now()->toTimeString();
        
        return $query->where('is_active', true)
            ->where('deal_date', today())
            ->where(function($query) use ($currentTime) {
                // Normal deals (start_time < end_time)
                $query->where(function($subQuery) use ($currentTime) {
                    $subQuery->whereRaw('start_time <= end_time')
                             ->whereRaw('? BETWEEN start_time AND end_time', [$currentTime]);
                })
                // Deals that cross midnight (start_time > end_time)
                ->orWhere(function($subQuery) use ($currentTime) {
                    $subQuery->whereRaw('start_time > end_time')
                             ->whereRaw('? >= start_time OR ? <= end_time', [$currentTime, $currentTime]);
                });
            });
    }

    /**
     * Check if deal is currently running
     */
    public function isRunning(): bool
    {
        if (!$this->is_active) {
            return false;
        }
        
        $now = now();
        $dealDate = $this->deal_date;
        
        // Check if deal is on today's date
        if (!$dealDate->isToday()) {
            return false;
        }
        
        $dealStart = Carbon::parse($dealDate->format('Y-m-d') . ' ' . $this->start_time->format('H:i:s'));
        $dealEnd = Carbon::parse($dealDate->format('Y-m-d') . ' ' . $this->end_time->format('H:i:s'));
        
        // Handle deals that cross midnight (end time is next day)
        if ($dealEnd->lessThan($dealStart)) {
            $dealEnd->addDay();
            // Check if current time is after start today OR before end tomorrow
            return $now->greaterThanOrEqualTo($dealStart) || $now->lessThanOrEqualTo($dealEnd->copy()->subDay());
        }
        
        return $now->between($dealStart, $dealEnd);
    }

    /**
     * Get remaining quantity
     */
    public function getRemainingQuantityAttribute()
    {
        if (!$this->max_quantity) {
            return null;
        }
        
        return max(0, $this->max_quantity - $this->sold_quantity);
    }

    /**
     * Check if deal is sold out
     */
    public function isSoldOut(): bool
    {
        return $this->max_quantity && $this->sold_quantity >= $this->max_quantity;
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute()
    {
        if (!$this->is_active) {
            return 'gray';
        }
        
        if ($this->deal_date->isToday()) {
            return $this->isRunning() ? 'green' : 'yellow';
        }
        
        if ($this->deal_date->isFuture()) {
            return 'blue';
        }
        
        return 'red';
    }

    /**
     * Get status text
     */
    public function getStatusTextAttribute()
    {
        if (!$this->is_active) {
            return 'Inactive';
        }
        
        if ($this->isSoldOut()) {
            return 'Sold Out';
        }
        
        if ($this->deal_date->isToday()) {
            if ($this->isRunning()) {
                return 'Live Now';
            } elseif ($this->hasStarted()) {
                return 'Ended Today';
            } else {
                return 'Starting Today';
            }
        }
        
        if ($this->deal_date->isFuture()) {
            return 'Upcoming';
        }
        
        return 'Expired';
    }
    
    /**
     * Check if deal has started
     */
    public function hasStarted(): bool
    {
        $now = now();
        $dealStart = Carbon::parse($this->deal_date->format('Y-m-d') . ' ' . $this->start_time->format('H:i:s'));
        
        return $now->greaterThanOrEqualTo($dealStart);
    }
}
