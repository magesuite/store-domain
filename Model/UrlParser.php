<?php

declare(strict_types=1);

namespace MageSuite\StoreDomain\Model;

class UrlParser
{
    public function __construct(
        protected \Magento\Framework\DataObjectFactory $dataObjectFactory,
        protected \Magento\Framework\App\Request\Http $request,
        protected \Magento\Framework\App\Request\PathInfo $pathInfo
    ) {
    }

    public function parse(string $url): \Magento\Framework\DataObject
    {
        $parsedData = parse_url($url); // phpcs:ignore Magento2.Functions.DiscouragedFunction

        return $this->dataObjectFactory->create(['data' => $parsedData]);
    }

    public function getCode(): string
    {
        $pathInfo = $this->pathInfo->getPathInfo($this->request->getRequestUri(), $this->request->getBaseUrl());
        $pathParts = explode('/', ltrim($pathInfo, '/'), 2);

        return current($pathParts);
    }
}
