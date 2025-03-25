<?php

declare(strict_types=1);

namespace MageSuite\StoreDomain\Helper;

class Configuration
{
    public const XML_CONFIG_PATH_WEB_URL_RESOLVE_STORE_BY_URL = 'web/url/resolve_store_by_url';

    public function __construct(
        protected \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
    ) {
    }

    public function isResolveStoreByUrlEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_CONFIG_PATH_WEB_URL_RESOLVE_STORE_BY_URL);
    }
}
