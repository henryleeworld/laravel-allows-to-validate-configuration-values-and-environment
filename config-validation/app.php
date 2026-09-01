<?php

use AshAllenDesign\ConfigValidator\Services\Rule;

return [
    Rule::make('name')->rules(['string']),

    Rule::make('env')->rules(['string']),

    Rule::make('debug')->rules(['bool']),

    Rule::make('url')->rules(['url']),

    Rule::make('timezone')->rules(['string']),

    Rule::make('locale')->rules(['string']),

    Rule::make('fallback_locale')->rules(['string']),

    Rule::make('faker_locale')->rules(['string']),

    Rule::make('cipher')->rules(['string']),

    Rule::make('key')->rules(['string']),

    Rule::make('previous_keys')->rules(['array']),

    Rule::make('maintenance')->rules(['array']),
];
