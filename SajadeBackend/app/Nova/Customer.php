<?php
namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Password;
use Illuminate\Http\Request;
use Laravel\Nova\Resource;

class Customer extends Resource
{
    public static $model = \App\Models\Customer::class;

    public static $title = 'username';

    public static $search = [
        'id', 'username', 'email', 'phone', 'city'
    ];

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),

            Text::make('Username')
                ->sortable()
                ->rules('required', 'max:255'),

            Text::make('Email')
                ->sortable()
                ->rules('required', 'email', 'max:254'),

            Password::make('Password')
                ->onlyOnForms()
                ->creationRules('required', 'string', 'min:8')
                ->updateRules('nullable', 'string', 'min:8'),

            Text::make('Phone')
                ->rules('required', 'max:20'),

            Text::make('Street')
                ->rules('required', 'max:255'),

            Text::make('House Nr', 'house_nr')
                ->rules('required', 'max:50'),

            Text::make('City')
                ->rules('required', 'max:255'),
            Text::make('Zip')
                ->rules('required', 'max:255'),
        ];
    }
}