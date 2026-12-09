<?php

declare(strict_types=1);

namespace MageSuite\StoreDomain\Test\Integration\Model;

class UrlParserTest extends \PHPUnit\Framework\TestCase
{
    protected ?\Magento\Framework\App\Request\Http $request;
    protected ?\MageSuite\StoreDomain\Model\UrlParser $urlParser;

    protected function setUp(): void
    {
        $objectManager = \Magento\TestFramework\Helper\Bootstrap::getObjectManager();
        $this->request = $objectManager->create(\Magento\Framework\App\Request\Http::class);
        $this->urlParser = $objectManager->create(\MageSuite\StoreDomain\Model\UrlParser::class, [
            'request' => $this->request
        ]);
        $objectManager->addSharedInstance($this->urlParser, \MageSuite\StoreDomain\Model\UrlParser::class, true);
    }

    public function testItReturnsCorrectParsedData(): void
    {
        $data = $this->urlParser->parse('https://example.com/some/path');

        $this->assertEquals('https', $data->getScheme());
        $this->assertEquals('example.com', $data->getHost());
        $this->assertEquals('/some/path', $data->getPath());
    }

    /**
     * @dataProvider urlDataProvider
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('urlDataProvider')]
    public function testItReturnsProperCode(string $requestUrl, ?string $expectedCode): void
    {
        $urlParts = $this->urlParser->parse($requestUrl);
        $this->request->setRequestUri($requestUrl);
        $this->request->setBaseUrl($urlParts->getScheme() . '://' . $urlParts->getHost());

        $this->assertEquals($expectedCode, $this->urlParser->getCode());
    }

    public static function urlDataProvider(): array
    {
        return [
            ['https://example.com/en/path', 'en'],
            ['https://example.com/en/', 'en'],
            ['https://example.com/en', 'en'],
            ['https://example.com/de/path', 'de'],
            ['https://example.com/de/', 'de'],
            ['https://example.com/de', 'de'],
            ['https://example.com/', '']
        ];
    }
}
