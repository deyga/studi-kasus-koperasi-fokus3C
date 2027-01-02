<?php

class ProductHandler
{
    private ProductService $service;

    public function __construct()
    {
        $this->service = new ProductService();
    }

    public function index(): void
    {
        $user = Auth::user();
        Response::json(200, ['data' => $this->service->all($user['role'] === 'admin')]);
    }

    public function show(int $id): void
    {
        Auth::user();
        Response::json(200, ['data' => $this->service->get($id)]);
    }

    public function store(): void
    {
        $user = Auth::user(['admin']);
        Response::json(201, ['data' => $this->service->create(Request::json(), $user['id'])]);
    }

    public function update(int $id): void
    {
        $user = Auth::user(['admin']);
        Response::json(200, ['data' => $this->service->update($id, Request::json(), $user['id'])]);
    }

    public function destroy(int $id): void
    {
        $user = Auth::user(['admin']);
        $this->service->deactivate($id, $user['id']);
        Response::json(200, ['message' => 'Produk dinonaktifkan']);
    }
}
