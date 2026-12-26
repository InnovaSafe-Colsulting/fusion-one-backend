<?php

namespace App\Services\Admin;

use App\Context\TenantContext;
use App\Repositories\Interfaces\Admin\PaymentMethodRepositoryInterface;
use App\Services\CacheService;

class PaymentMethodService
{
    public function __construct(
        private PaymentMethodRepositoryInterface $repository,
        private TenantContext $tenantContext,
    ) {}

    private function tenantId(): int
    {
        return (int) $this->tenantContext->getTenantId();
    }

    private function mapData(array $data): array
    {
        if (array_key_exists('config', $data)) {
            $data['configuration'] = $data['config'];
            unset($data['config']);
        }
        return $data;
    }

    public function getAll(array $filters = []): mixed
    {
        return $this->repository->all($filters);
    }

    public function getById(int $id): mixed
    {
        return $this->repository->findWithConfigs($id);
    }

    public function create(array $data): mixed
    {
        $data['code'] = str($data['name'])->slug('-')->toString();
        $result = $this->repository->create($this->mapData($data));
        CacheService::flushPaymentMethods($this->tenantId());
        return $result;
    }

    public function update(int $id, array $data): mixed
    {
        $result = $this->repository->update($id, $this->mapData($data));
        CacheService::flushPaymentMethods($this->tenantId());
        return $result;
    }

    public function delete(int $id): bool
    {
        $result = $this->repository->delete($id);
        CacheService::flushPaymentMethods($this->tenantId());
        return $result;
    }

    public function toggleStatus(int $id, bool $isActive): mixed
    {
        $result = $this->repository->updateStatus($id, $isActive);
        CacheService::flushPaymentMethods($this->tenantId());
        return $result;
    }

    public function getActive(): mixed
    {
        $key = CacheService::paymentMethodsActiveKey($this->tenantId());
        return CacheService::remember($key, CacheService::TTL_SHORT, fn() => $this->repository->allActive());
    }


}
