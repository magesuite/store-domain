<?php

declare(strict_types=1);

namespace MageSuite\StoreDomain\Plugin\Magento\Framework\App\Request\PathInfoProcessorInterface;

class TrimRequestedCodeFromPathInfo
{
    public function __construct(
        protected \MageSuite\StoreDomain\Model\UrlParser $urlParser,
        protected \MageSuite\StoreDomain\Helper\Configuration $configuration,
        protected \MageSuite\StoreDomain\Model\StoreUrlMap $storeUrlMap
    ) {
    }

    public function afterProcess(\Magento\Framework\App\Request\PathInfoProcessorInterface $subject, $result): string
    {
        if (!$this->configuration->isResolveStoreByUrlEnabled()) {
            return $result;
        }

        $requestedCode = $this->urlParser->getCode();

        if (!$this->storeUrlMap->validateRequestedCode($requestedCode)) {
            return $result;
        }

        if (str_starts_with($result, '/' . $requestedCode)) {
            $result = substr($result, strlen($requestedCode) + 1);
        }

        return $result ?: '/';
    }
}
