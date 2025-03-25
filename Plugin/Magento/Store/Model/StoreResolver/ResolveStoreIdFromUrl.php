<?php

declare(strict_types=1);

namespace MageSuite\StoreDomain\Plugin\Magento\Store\Model\StoreResolver;

class ResolveStoreIdFromUrl
{
    protected bool $isProcessing = false;
    public function __construct(
        protected \Magento\Framework\App\Request\Http $request,
        protected \MageSuite\StoreDomain\Model\StoreUrlMap $storeUrlMap,
        protected \MageSuite\StoreDomain\Helper\Configuration $configuration
    ) {
    }

    public function beforeGetCurrentStoreId(\Magento\Store\Model\StoreResolver $subject): void
    {
        if (!$this->configuration->isResolveStoreByUrlEnabled() || $this->isProcessing) {
            return;
        }

        if (!$this->request->getParam(\Magento\Store\Model\StoreManagerInterface::PARAM_NAME)) {
            $this->isProcessing = true;
            $storeCode = $this->storeUrlMap->resolve();
            $this->isProcessing = false;
            if ($storeCode) {
                $this->request->setParam(\Magento\Store\Model\StoreManagerInterface::PARAM_NAME, $storeCode);
            }
        }
    }
}
