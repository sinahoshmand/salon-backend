<?php

test('the application returns a successful response', function () {
    $response = $this->get('/api/v1/main/salons');

    $response->assertStatus(200);
});
