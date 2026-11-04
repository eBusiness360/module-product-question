<?php
/**
 * @author    eBusiness360 – Maxime LESGUILLIER aka Maxcode
 * @copyright Copyright © 2026 eBusiness360 – Maxime LESGUILLIER aka Maxcode. Tous droits réservés.
 * @license   Licence propriétaire — voir le fichier LICENSE
 * @package   Maxcode_ProductQuestion
 */
declare(strict_types=1);

namespace Maxcode\ProductQuestion\Test\Unit\Model;

use Magento\Framework\App\DeploymentConfig;
use Maxcode\ProductQuestion\Model\LinkSigner;
use PHPUnit\Framework\TestCase;

class LinkSignerTest extends TestCase
{
    private function signer(string $key = 'cle-de-test'): LinkSigner
    {
        $config = $this->createMock(DeploymentConfig::class);
        $config->method('get')->with('crypt/key')->willReturn($key);

        return new LinkSigner($config);
    }

    public function testSignatureIsStableAndShort(): void
    {
        $signer = $this->signer();

        $this->assertSame($signer->sign(42), $signer->sign(42));
        $this->assertSame(24, strlen($signer->sign(42)));
    }

    public function testValidSignatureIsAccepted(): void
    {
        $signer = $this->signer();

        $this->assertTrue($signer->isValid(42, $signer->sign(42)));
    }

    public function testSignatureOfAnotherProductIsRejected(): void
    {
        $signer = $this->signer();

        $this->assertFalse($signer->isValid(43, $signer->sign(42)));
    }

    public function testSignatureMadeWithAnotherKeyIsRejected(): void
    {
        $this->assertFalse($this->signer('cle-a')->isValid(42, $this->signer('cle-b')->sign(42)));
    }

    public function testEmptySignatureAndInvalidIdAreRejected(): void
    {
        $signer = $this->signer();

        $this->assertFalse($signer->isValid(42, ''));
        $this->assertFalse($signer->isValid(0, $signer->sign(0)));
    }
}
