<?php

use AshAllenDesign\ConfigValidator\Services\Rule;

return [
    Rule::make('default')->rules(['string', 'in:smtp,sendmail,mailgun,ses,postmark,log,array']),

    Rule::make('mailers')->rules(['array']),

    Rule::make('mailers.smtp')->rules(['array']),
    Rule::make('mailers.smtp.transport')->rules(['string']),
    Rule::make('mailers.smtp.scheme')->rules(['string', 'nullable']),
    Rule::make('mailers.smtp.url')->rules(['string', 'nullable']),
    Rule::make('mailers.smtp.host')->rules(['string']),
    Rule::make('mailers.smtp.port')->rules(['integer']),
    Rule::make('mailers.smtp.username')->rules(['string', 'nullable']),
    Rule::make('mailers.smtp.password')->rules(['string', 'nullable']),
    Rule::make('mailers.smtp.timeout')->rules(['integer', 'nullable']),
    Rule::make('mailers.smtp.local_domain')->rules(['string']),

    Rule::make('mailers.ses')->rules(['array']),
    Rule::make('mailers.ses.transport')->rules(['string']),

    /*
    Rule::make('mailers.mailgun')->rules(['array']),
    Rule::make('mailers.mailgun.transport')->rules(['string']),
    */

    Rule::make('mailers.postmark')->rules(['array']),
    Rule::make('mailers.postmark.transport')->rules(['string']),

    Rule::make('mailers.resend')->rules(['array']),
    Rule::make('mailers.resend.transport')->rules(['string']),

    Rule::make('mailers.sendmail')->rules(['array']),
    Rule::make('mailers.sendmail.transport')->rules(['string']),
    Rule::make('mailers.sendmail.path')->rules(['string']),

    Rule::make('mailers.log')->rules(['array']),
    Rule::make('mailers.log.transport')->rules(['string']),
    Rule::make('mailers.log.channel')->rules(['string', 'nullable']),

    Rule::make('mailers.array')->rules(['array']),
    Rule::make('mailers.array.transport')->rules(['string']),

    Rule::make('mailers.roundrobin')->rules(['array']),
    Rule::make('mailers.roundrobin.transport')->rules(['string']),
    Rule::make('mailers.roundrobin.mailers')->rules(['array']),
    Rule::make('mailers.roundrobin.retry_after')->rules(['integer']),

    Rule::make('from')->rules(['array']),
    Rule::make('from.address')->rules(['string']),
    Rule::make('from.name')->rules(['string']),
];
