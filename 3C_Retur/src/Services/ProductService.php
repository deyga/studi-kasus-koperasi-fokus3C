<?php

class ProductService
{
    private ProductRepository $products;
    private AuditRepository $audit;

    public function __construct()
    {
        $this->products = new ProductRepository();
        $this->audit = new AuditRepository();
    }

    public function all(bool $includeInactive): array
    {
        return $this->products->all($includeInactive);
    }

    public function get(int $id): array
    {
        return $this->products->find($id) ?? throw new HttpException(404, 'Produk tidak ditemukan');
    }

    public function create(array $input, int $userId): array
    {
        $data = $this->validate($input);

        return $this->save(function () use ($data, $userId) {
            $id = $this->products->create($data);
            $this->audit->record($userId, 'tambah', 'product', $id, $data);

            return $id;
        });
    }

    public function update(int $id, array $input, int $userId): array
    {
        $old = $this->get($id);
        $data = $this->validate($input);
        $data['is_active'] = (int) filter_var($input['is_active'] ?? $old['is_active'], FILTER_VALIDATE_BOOLEAN);

        return $this->save(function () use ($id, $old, $data, $userId) {
            $this->products->update($id, $data);
            $this->audit->record($userId, 'ubah', 'product', $id, ['lama' => $old, 'baru' => $data]);

            return $id;
        });
    }

    public function deactivate(int $id, int $userId): void
    {
        $this->get($id);
        $this->save(function () use ($id, $userId) {
            $this->products->deactivate($id);
            $this->audit->record($userId, 'nonaktifkan', 'product', $id, []);

            return $id;
        });
    }

    private function save(callable $work): array
    {
        $db = Database::connection();
        $db->beginTransaction();
        try {
            $id = $work();
            $db->commit();
        } catch (PDOException $e) {
            $db->rollBack();
            if (($e->errorInfo[1] ?? 0) === 1062) {
                throw new HttpException(409, 'SKU sudah dipakai produk lain');
            }
            throw $e;
        }

        return $this->get($id);
    }

    private function validate(array $input): array
    {
        $sku = is_string($input['sku'] ?? null) ? trim($input['sku']) : '';
        $name = is_string($input['name'] ?? null) ? trim($input['name']) : '';
        $price = $input['price'] ?? null;

        if (!preg_match('/^[A-Za-z0-9-]{1,30}$/', $sku)) {
            throw new HttpException(422, 'SKU wajib diisi, maksimal 30 karakter (huruf, angka, tanda -)');
        }
        if ($name === '' || mb_strlen($name) > 100) {
            throw new HttpException(422, 'Nama wajib diisi, maksimal 100 karakter');
        }
        if (!is_numeric($price) || $price < 0 || $price > 999999999) {
            throw new HttpException(422, 'Harga harus angka antara 0 dan 999999999');
        }

        return ['sku' => $sku, 'name' => $name, 'price' => round((float) $price, 2)];
    }
}
