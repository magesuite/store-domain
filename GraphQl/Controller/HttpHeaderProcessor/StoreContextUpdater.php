<?php

declare(strict_types=1);

namespace MageSuite\StoreDomain\GraphQl\Controller\HttpHeaderProcessor;

class StoreContextUpdater implements \Magento\GraphQl\Controller\HttpHeaderProcessorInterface
{
    public function __construct(
        protected \Magento\Framework\App\Http\Context $context,
        protected \MageSuite\StoreDomain\Model\StoreUrlMap $storeUrlMap,
        protected \MageSuite\StoreDomain\Helper\Configuration $configuration
    ) {
    }

    public function processHeaderValue(string $headerValue): void
    {
        if (!$this->configuration->isResolveStoreByUrlEnabled()) {
            return;
        }

        $storeCode = $this->storeUrlMap->resolve();
        $this->context->setValue(\Magento\Store\Model\StoreManagerInterface::CONTEXT_STORE, $storeCode, null);
    }
}
