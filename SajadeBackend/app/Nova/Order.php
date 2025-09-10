<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;

class Order extends Resource
{
    public static $model = \App\Models\Order::class;

    public static $title = 'order_id';

    public static $search = [
        'order_id', 'payer_name', 'payer_email',
    ];

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Order ID'),
            Text::make('Payer Name'),
            Text::make('Payer Email'),
            Number::make('Amount'),
            Text::make('Currency'),
            Text::make('Status'),
            Textarea::make('Shipping Address'),
            Textarea::make('Items'),
            DateTime::make('Created At')->readonly(),
            DateTime::make('Updated At')->readonly(),
        ];
    }
}