<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use App\Models\Order;
use Carbon\Carbon;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SalesOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $currency_symbol = config('settings.currency_symbol');


        $totalOrdersLast8Hours = Order::where('created_at', '>=', Carbon::now()->subHours(8))
            ->where('pay_type', '<>', 4)
            ->count();

        $totalIncomeLast8Hours = Order::where('created_at', '>=', Carbon::now()->subHours(8))
            ->where('pay_type', '<>', 4)
            ->sum('total_price');

        // $totalCustomersLast8Hours = Customer::where('created_at', '>=', Carbon::now()->subHours(8))->count();


        return [
            Stat::make('Cantidad de Ordenes',$totalOrdersLast8Hours)
                    ->description("Total de ordenes del dia")
                    ->descriptionIcon('heroicon-o-inbox-stack', IconPosition::Before)
                    ->chart([1,5,10,50])
                    ->color('success'),

            Stat::make('Ingreso', $currency_symbol. $totalIncomeLast8Hours)
                    ->description("Total de ingreso del dia")
                    ->descriptionIcon('heroicon-o-banknotes', IconPosition::Before)
                    ->chart([1,5,30, 50])
                    ->color('success'),
            
            // Stat::make('Clientes',     $totalCustomersLast8Hours)
            //         ->description("Last 30 days customers count")
            //         ->descriptionIcon('heroicon-o-user-group', IconPosition::Before)
            //         ->chart([1,5,15, 25])
            //         ->color('success'),       
        ];
    }
}
