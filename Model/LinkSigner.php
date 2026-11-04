<?php
/**
 * @author    eBusiness360 – Maxime LESGUILLIER aka Maxcode
 * @copyright Copyright © 2026 eBusiness360 – Maxime LESGUILLIER aka Maxcode. Tous droits réservés.
 * @license   Licence propriétaire — voir le fichier LICENSE
 * @package   Maxcode_ProductQuestion
 */
declare(strict_types=1);

namespace Maxcode\ProductQuestion\Model;

use Magento\Framework\App\DeploymentConfig;
use Magento\Framework\Config\ConfigOptionsListConstants;

/**
 * Signe le lien « poser une question » généré sur la fiche produit.
 *
 * Le formulaire de contact ne pré-remplit le message que pour un lien émis par la fiche produit :
 * sans signature, n'importe qui pourrait fabriquer une adresse qui révèle le nom d'un produit
 * réservé à certains clients, ou qui écrit un texte de son choix dans le formulaire d'un visiteur.
 */
class LinkSigner
{
    private const SIGNATURE_LENGTH = 24;

    /**
     * @param DeploymentConfig $deploymentConfig Configuration de déploiement (clé de chiffrement).
     */
    public function __construct(private readonly DeploymentConfig $deploymentConfig)
    {
    }

    /**
     * Signature d'un identifiant produit.
     *
     * @param int $productId Identifiant du produit.
     *
     * @return string
     */
    public function sign(int $productId): string
    {
        $key = (string) $this->deploymentConfig->get(ConfigOptionsListConstants::CONFIG_PATH_CRYPT_KEY);

        return substr(hash_hmac('sha256', 'product_question:' . $productId, $key), 0, self::SIGNATURE_LENGTH);
    }

    /**
     * Indique si la signature correspond bien à l'identifiant produit.
     *
     * @param int    $productId Identifiant du produit.
     * @param string $signature Signature reçue dans l'adresse.
     *
     * @return bool
     */
    public function isValid(int $productId, string $signature): bool
    {
        return $productId > 0 && $signature !== '' && hash_equals($this->sign($productId), $signature);
    }
}
