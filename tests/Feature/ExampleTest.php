<?php

use function Pest\Laravel\get;

it('serves the home page', function () {
    get('/')->assertOk();
});
