<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Image as NovaImage;
use Ebess\AdvancedNovaMediaLibrary\Fields\Images;
use Laravel\Nova\Resource;
use Illuminate\Http\Request;

class PrayerMat extends Resource
{
    public static $model = \App\Models\PrayerMat::class;

    public static $title = 'name';

    public static $search = [
        'id', 'name',
    ];

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),

            // Logo field using Nova's built-in Image field.
            NovaImage::make('Logo')
                ->disk('public')
                ->path('logos'),

            Text::make('Name')
                ->sortable()
                ->rules('required', 'max:255'),

            Text::make('Stars')
                ->sortable()
                ->rules('required', 'max:255'),

            Text::make('Description')
                ->hideFromIndex()
                ->rules('nullable', 'max:1000'),

            Number::make('Price')
                ->step(0.01)
                ->sortable()
                ->rules('required', 'numeric'),

            Text::make('Colors'),

            // New fields for story, width, height, and thickness
            Text::make('Story')
                ->hideFromIndex()
                ->rules('nullable', 'max:2000'),

            Number::make('Width')
                ->step(0.01)
                ->rules('nullable', 'numeric')
                ->hideFromIndex(),

            Number::make('Height')
                ->step(0.01)
                ->rules('nullable', 'numeric')
                ->hideFromIndex(),

            Number::make('Thickness')
                ->step(0.01)
                ->rules('nullable', 'numeric')
                ->hideFromIndex(),

            // Use the Advanced Nova Media Library field for multiple image uploads.
            Images::make('Gallery', 'my_multi_collection')
        ];
    }
}