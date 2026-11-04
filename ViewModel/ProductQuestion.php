<?php
/**
 * @author    eBusiness360 – Maxime LESGUILLIER aka Maxcode
 * @copyright Copyright © 2026 eBusiness360 – Maxime LESGUILLIER aka Maxcode. Tous droits réservés.
 * @license   Licence propriétaire — voir le fichier LICENSE
 * @package   Maxcode_ProductQuestion
 */
declare(strict_types=1);

namespace Maxcode\ProductQuestion\ViewModel;

use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\ScopeInterface;
use Maxcode\ProductQuestion\Model\LinkSigner;

/**
 * Données du bloc « question sur ce produit » (fiche produit) et du message pré-rempli (formulaire de contact).
 */
class ProductQuestion implements ArgumentInterface
{
    public const PARAM_PRODUCT = 'product_question';
    public const PARAM_SIGNATURE = 'pq_sig';

    private const CONFIG_PATH = 'maxcode_product_question/general/';
    private const MAX_NAME_LENGTH = 200;

    /**
     * @param ScopeConfigInterface       $scopeConfig       Configuration.
     * @param UrlInterface               $urlBuilder        Constructeur d'adresses.
     * @param RequestInterface           $request           Requête courante.
     * @param ProductRepositoryInterface $productRepository Dépôt de produits.
     * @param LinkSigner                 $linkSigner        Signature des liens.
     */
    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly UrlInterface $urlBuilder,
        private readonly RequestInterface $request,
        private readonly ProductRepositoryInterface $productRepository,
        private readonly LinkSigner $linkSigner
    ) {
    }

    /**
     * Le bloc est-il activé pour la vue courante ?
     *
     * @return bool
     */
    public function isEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(self::CONFIG_PATH . 'enabled', ScopeInterface::SCOPE_STORE);
    }

    /**
     * Titre du bloc.
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->getConfiguredText('title') ?: (string) __('Have a question about this product?');
    }

    /**
     * Texte d'accompagnement.
     *
     * @return string
     */
    public function getText(): string
    {
        return $this->getConfiguredText('text') ?: (string) __('Write to us, we will get back to you as soon as possible.');
    }

    /**
     * Libellé du bouton.
     *
     * @return string
     */
    public function getButtonLabel(): string
    {
        return $this->getConfiguredText('button_label') ?: (string) __('Ask a question');
    }

    /**
     * Adresse du formulaire de contact, avec le produit mentionné.
     *
     * @param ProductInterface $product Produit de la fiche.
     *
     * @return string
     */
    public function getQuestionUrl(ProductInterface $product): string
    {
        $productId = (int) $product->getId();

        return $this->urlBuilder->getUrl('contact', [
            '_query' => [
                self::PARAM_PRODUCT => $productId,
                self::PARAM_SIGNATURE => $this->linkSigner->sign($productId),
            ],
        ]);
    }

    /**
     * Début du message à pré-remplir dans le formulaire de contact, ou chaîne vide.
     *
     * @return string
     */
    public function getPrefillMessage(): string
    {
        if (!$this->isEnabled()) {
            return '';
        }

        $productId = (int) $this->request->getParam(self::PARAM_PRODUCT);
        $signature = (string) $this->request->getParam(self::PARAM_SIGNATURE);

        if (!$this->linkSigner->isValid($productId, $signature)) {
            return '';
        }

        try {
            $product = $this->productRepository->getById($productId);
        } catch (NoSuchEntityException) {
            return '';
        }

        $name = trim(mb_substr(strip_tags((string) $product->getName()), 0, self::MAX_NAME_LENGTH));
        $sku = trim(strip_tags((string) $product->getSku()));

        if ($name === '') {
            return '';
        }

        return (string) __('My question is about the product "%1" (ref. %2):', $name, $sku) . "\n\n";
    }

    /**
     * Texte saisi en administration pour la vue courante, sans espaces superflus.
     *
     * @param string $field Champ de configuration.
     *
     * @return string
     */
    private function getConfiguredText(string $field): string
    {
        return trim((string) $this->scopeConfig->getValue(self::CONFIG_PATH . $field, ScopeInterface::SCOPE_STORE));
    }
}
