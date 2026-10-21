<?php

declare(strict_types=1);

namespace MageSuite\StoreDomain\Observer;

class RebuildStoreUrlMap implements \Magento\Framework\Event\ObserverInterface
{
    public function __construct(
        protected \MageSuite\StoreDomain\Model\StoreUrlMap $storeUrlMap
    ) {
    }

    public function execute(\Magento\Framework\Event\Observer $observer): void
    {
        $this->storeUrlMap->invalidate();
    }
}
