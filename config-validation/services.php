<?php

use AshAllenDesign\ConfigValidator\Services\Rule;

return [
    /*
    Rule::make('mailgun')->rules(['array']),
    Rule::make('mailgun.domain')->rules(['string', 'nullable']),
    Rule::make('mailgun.secret')->rules(['string', 'nullable']),
    Rule::make('mailgun.endpoint')->rules(['string']),
    */

    Rule::make('postmark')->rules(['array']),
    Rule::make('postmark.key')->rules(['string', 'nullable']),

    Rule::make('resend')->rules(['array']),
    Rule::make('resend.key')->rules(['string', 'nullable']),

    Rule::make('ses')->rules(['array']),
    Rule::make('ses.key')->rules(['string', 'nullable']),
    Rule::make('ses.secret')->rules(['string', 'nullable']),
    Rule::make('ses.region')->rules(['string']),

    Rule::make('slack')->rules(['array']),
    Rule::make('slack.notifications')->rules(['array']),
    Rule::make('slack.notifications.bot_user_oauth_token')->rules(['string', 'nullable']),
    Rule::make('slack.notifications.channel')->rules(['string', 'nullable']),
];
