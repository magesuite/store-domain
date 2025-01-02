<?php

declare(strict_types=1);

namespace MageSuite\StoreDomain\Model;

class StoreProvider
{
    public function __construct(
        protected \Magento\Store\Api\StoreRepositoryInterface $storeRepository,
    ) {
    }

    public function getStores(): array
    {
        $stores = $this->storeRepository->getList();
        $stores = array_filter($stores, [$this, 'istStoreApplicable']);
        usort($stores, [$this, 'sortById']);
        usort($stores, [$this, 'sortBySortOrder']);

        return $stores;
    }

    protected function istStoreApplicable(\Magento\Store\Api\Data\StoreInterface $store): bool
    {
        return $store->getIsActive() && $store->getCode() !== \Magento\Store\Model\Store::ADMIN_CODE;
    }

    protected function sortById(\Magento\Store\Api\Data\StoreInterface $storeA, \Magento\Store\Api\Data\StoreInterface $storeB): int
    {
        return $storeA->getId() <=> $storeB->getId();
    }

    protected function sortBySortOrder(\Magento\Store\Api\Data\StoreInterface $storeA, \Magento\Store\Api\Data\StoreInterface $storeB): int
    {
        return $storeA->getSortOrder() <=> $storeB->getSortOrder();
    }
}
