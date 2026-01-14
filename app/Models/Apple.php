<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DomainException;

/**
 * Class Apple
 * @package App\Models
 */
class Apple extends Model
{
    const APPLE_COLORS = ['red', 'green', 'yellow'];
    protected $guarded = [];
    public $timestamps = false;

    const STATUS_ON_TREE = 'on_tree';
    const STATUS_ON_GROUND = 'on_ground';
    const STATUS_ROTTEN = 'rotten';

    protected $casts = [
        'eaten_percent' => 'float',
    ];

    /**
     * @return string
     */
    public function getStatusAttribute(): string
    {
        if ($this->fell_at_timestamp === null) {
            return self::STATUS_ON_TREE;
        }
        if (time() - $this->fell_at_timestamp > 5 * 3600) {
            return self::STATUS_ROTTEN;
        }
        return self::STATUS_ON_GROUND;
    }

    /**
     * @return bool
     */
    public function isRotten(): bool
    {
        return $this->status === self::STATUS_ROTTEN;
    }

    /**
     * @return bool
     */
    public function canEat(): bool
    {
        return $this->status === self::STATUS_ON_GROUND;
    }

    /**
     *
     */
    public function fallToGround(): void
    {
        if ($this->status !== self::STATUS_ON_TREE) {
            throw new DomainException('Яблоко уже не на дереве');
        }
        $this->fell_at_timestamp = time();
        $this->save();
    }

    /**
     * @param \App\Models\float $percent
     */
    public function eat(float $percent): void
    {
        if (!$this->canEat()) {
            if ($this->status === self::STATUS_ON_TREE) {
                throw new DomainException('Съесть нельзя, яблоко на дереве');
            }
            throw new DomainException('Яблоко испорчено, есть нельзя');
        }
        if ($percent <= 0 || $this->eaten_percent + $percent > 100) {
            throw new \InvalidArgumentException('Некорректный процент');
        }

        $this->eaten_percent += $percent;
        $this->save();

        if ($this->eaten_percent >= 100) {
            $this->delete();
        }
    }

    /**
     *
     */
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($apple) {
            if (!isset($apple->created_at_timestamp)) {
                $apple->created_at_timestamp = time();
            }
        });
    }

    /**
     * @param string $color
     * @return bool
     */
    public static function isValidColor(string $color)
    {
        return in_array($color, self::APPLE_COLORS);
    }


    /**
     * Генерация случайного яблока
     * @return mixed
     */
    public static function createRandom()
    {
        $colors = self::APPLE_COLORS;
        return self::create([
            'color' => $colors[array_rand($colors)],
            'created_at_timestamp' => time() - mt_rand(0, 86400),
        ]);
    }
}
