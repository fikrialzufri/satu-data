<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Carbon\CarbonImmutable;

class PageVisit extends Model
{
    use HasFactory;

    protected $table = 'page_visits';
    protected $guarded = ['id'];
    protected $fillable = [
        'url', 'ip', 'user_agent', 'period', 'period_date', 'count'
    ];

    protected $casts = [
        'period_date' => 'date',
        'count' => 'integer',
    ];

    public static function aggregated(string $period): array
    {
        $period = strtolower($period);
        $periods = ['daily', 'monthly', 'yearly'];
        
        if (!in_array($period, $periods, true)) {
            return [];
        }

        return self::where('period', $period)
            ->orderBy('period_date')
            ->get()
            ->map(function ($visit) {
                return [
                    'iid' => $visit->id,
                    'url' => $visit->url,
                    'count' => $visit->count,
                    'period_date' => $visit->period_date->toDateString(),
                ];
            })
            ->toArray();
    }

    public static function recordVisit(string $url, string $ip, ?string $userAgent = null): void
    {
        $now = CarbonImmutable::now();
        
        $periods = [
            'daily' => $now->startOfDay(),
            'monthly' => $now->startOfMonth(),
            'yearly' => $now->startOfYear(),
        ];

        foreach ($periods as $period => $periodDate) {
            self::upsert([
                'url' => $url,
                'ip' => $ip,
                'user_agent' => $userAgent,
                'period' => $period,
                'period_date' => $periodDate->toDateString(),
                'count' => 1,
                'updated_at' => now(),
            ], ['url', 'ip', 'period', 'period_date'], ['count', 'updated_at']);
        }
    }

    public static function getTotals(array $periods = ['daily', 'monthly', 'yearly']): array
    {
        $results = [];
        foreach ($periods as $period) {
            $total = self::where('period', $period)->sum('count');
            $results[$period] = (int) $total;
        }
        return $results;
    }
}