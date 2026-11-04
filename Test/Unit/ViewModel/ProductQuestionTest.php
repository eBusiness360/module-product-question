<?php
/**
 * @author    eBusiness360 – Maxime LESGUILLIER aka Maxcode
 * @copyright Copyright © 2026 eBusiness360 – Maxime LESGUILLIER aka Maxcode. Tous droits réservés.
 * @license   Licence propriétaire — voir le fichier LICENSE
 * @package   Maxcode_ProductQuestion
 */
declare(strict_types=1);

namespace Maxcode\ProductQuestion\Test\Unit\ViewModel;

use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\UrlInterface;
use Maxcode\ProductQuestion\Model\LinkSigner;
use Maxcode\ProductQuestion\ViewModel\ProductQuestion;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class ProductQuestionTest extends TestCase
{
    private ScopeConfigInterface&MockObject $scopeConfig;
    private RequestInterface&MockObject $request;
    private ProductRepositoryInterface&MockObject $repository;
    private LinkSigner&MockObject $signer;
    private UrlInterface&MockObject $urlBuilder;

    protected function setUp(): void
    {
        $this->scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $this->request = $this->createMock(RequestInterface::class);
        $this->repository = $this->createMock(ProductRepositoryInterface::class);
        $this->signer = $this->createMock(LinkSigner::class);
        $this->urlBuilder = $this->createMock(UrlInterface::class);
    }

    private function viewModel(): ProductQuestion
    {
        return new ProductQuestion(
            $this->scopeConfig,
            $this->urlBuilder,
            $this->request,
            $this->repository,
            $this->signer
        );
    }

    private function request(int $productId, string $signature): void
    {
        $this->request->method('getParam')->willReturnMap([
            [ProductQuestion::PARAM_PRODUCT, null, $productId],
            [ProductQuestion::PARAM_SIGNATURE, null, $signature],
        ]);
    }

    private function product(string $name, string $sku): ProductInterface&MockObject
    {
        $product = $this->createMock(ProductInterface::class);
        $product->method('getName')->willReturn($name);
        $product->method('getSku')->willReturn($sku);

        return $product;
    }

    public function testNoPrefillWhenDisabled(): void
    {
        $this->scopeConfig->method('isSetFlag')->willReturn(false);
        $this->repository->expects($this->never())->method('getById');

        $this->assertSame('', $this->viewModel()->getPrefillMessage());
    }

    public function testNoPrefillWithInvalidSignature(): void
    {
        $this->scopeConfig->method('isSetFlag')->willReturn(true);
        $this->request(42, 'fausse');
        $this->signer->method('isValid')->willReturn(false);
        $this->repository->expects($this->never())->method('getById');

        $this->assertSame('', $this->viewModel()->getPrefillMessage());
    }

    public function testNoPrefillWhenProductDoesNotExist(): void
    {
        $this->scopeConfig->method('isSetFlag')->willReturn(true);
        $this->request(42, 'ok');
        $this->signer->method('isValid')->willReturn(true);
        $this->repository->method('getById')->willThrowException(new NoSuchEntityException());

        $this->assertSame('', $this->viewModel()->getPrefillMessage());
    }

    public function testPrefillMentionsNameAndReference(): void
    {
        $this->scopeConfig->method('isSetFlag')->willReturn(true);
        $this->request(42, 'ok');
        $this->signer->method('isValid')->with(42, 'ok')->willReturn(true);
        $this->repository->method('getById')->with(42)->willReturn($this->product('Serveur A', 'SRV-1'));

        $message = $this->viewModel()->getPrefillMessage();

        $this->assertStringContainsString('Serveur A', $message);
        $this->assertStringContainsString('SRV-1', $message);
        $this->assertStringEndsWith("\n\n", $message);
    }

    public function testPrefillStripsMarkupFromName(): void
    {
        $this->scopeConfig->method('isSetFlag')->willReturn(true);
        $this->request(42, 'ok');
        $this->signer->method('isValid')->willReturn(true);
        $this->repository->method('getById')->willReturn($this->product('<b>Serveur</b> A', 'SRV-1'));

        $this->assertStringNotContainsString('<b>', $this->viewModel()->getPrefillMessage());
    }

    public function testQuestionUrlCarriesProductAndSignature(): void
    {
        $product = $this->createMock(ProductInterface::class);
        $product->method('getId')->willReturn('42');
        $this->signer->method('sign')->with(42)->willReturn('sig42');
        $this->urlBuilder->expects($this->once())->method('getUrl')
            ->with('contact', ['_query' => ['product_question' => 42, 'pq_sig' => 'sig42']])
            ->willReturn('https://boutique.test/contact/?product_question=42&pq_sig=sig42');

        $this->assertStringContainsString('pq_sig=sig42', $this->viewModel()->getQuestionUrl($product));
    }

    public function testConfiguredTextOverridesDefault(): void
    {
        $this->scopeConfig->method('getValue')->willReturn('  Un conseiller vous répond  ');

        $this->assertSame('Un conseiller vous répond', $this->viewModel()->getTitle());
    }
}
