<?php

class StockHandler
{
    public function index(): void
    {
        $user = Auth::user();
        $requested = isset($_GET['location_id']) ? (int) $_GET['location_id'] : null;

        Response::json(200, ['data' => (new StockService())->listFor($user, $requested)]);
    }
}
