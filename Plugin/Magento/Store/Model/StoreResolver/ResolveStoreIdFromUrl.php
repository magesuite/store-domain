<?php

declare(strict_types=1);

namespace MageSuite\StoreDomain\Plugin\Magento\Store\Model\StoreResolver;

class ResolveStoreIdFromUrl
{
    protected bool $isProcessing = false;
    protected bool $isStoreResolved = false;

    public function __construct(
        protected \Magento\Framework\App\Request\Http $request,
        protected \MageSuite\StoreDomain\Model\StoreUrlMap $storeUrlMap,
        protected \MageSuite\StoreDomain\Helper\Configuration $configuration
    ) {
    }

    public function beforeGetCurrentStoreId(\Magento\Store\Model\StoreResolver $subject): void
    {
        if (!$this->configuration->isResolveStoreByUrlEnabled() || $this->isProcessing || $this->isStoreResolved) {
            return;
        }

        $this->isProcessing = true;
        $resolvedStoreCode = $this->storeUrlMap->resolve();
        $requestedStoreCodeParam = $this->request->getParam(\Magento\Store\Model\StoreManagerInterface::PARAM_NAME);
        $this->isStoreResolved = true;

        if ($requestedStoreCodeParam && $this->storeUrlMap->isStoreFallbackApplied()) {
            $resolvedStoreCode = $requestedStoreCodeParam;
            $this->isStoreResolved = false;
        }
        $this->isProcessing = false;

        if ($resolvedStoreCode) {
            $this->request->setParam(\Magento\Store\Model\StoreManagerInterface::PARAM_NAME, $resolvedStoreCode);
        }
    }

    public function afterGetCurrentStoreId(\Magento\Store\Model\StoreResolver $subject, mixed $result): mixed
    {
        if ($this->isStoreResolved && $this->request->getParam(\Magento\Store\Model\StoreManagerInterface::PARAM_NAME)) {
            $this->request->setParam(\Magento\Store\Model\StoreManagerInterface::PARAM_NAME, null);
            $this->isStoreResolved = false;
        }

        return $result;
    }
}
