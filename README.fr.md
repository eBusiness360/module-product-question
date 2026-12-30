<div align="center">

[English](README.md) · **Français**

# Maxcode Product Question pour Magento 2

**Un bloc « Une question sur ce produit ? » sur la fiche produit, qui ouvre votre formulaire de contact avec le produit déjà mentionné. Gratuit, sans surcharge du cœur.**

![Licence : CLUF gratuit](https://img.shields.io/badge/licence-CLUF%20gratuit-1E4FA3)
![Magento 2.4](https://img.shields.io/badge/Magento-2.4.x-F26322)
![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4)
![Packagist](https://img.shields.io/packagist/v/maxcode/module-product-question?color=0F1E4D)

</div>

## Ce que fait le module

- **Un bloc question sur chaque fiche produit**, en bas de la colonne d'achat : un titre, un court texte et un
  bouton.
- **Le formulaire de contact s'ouvre avec le message déjà commencé** : nom et référence du produit. Votre client
  n'a plus qu'à écrire sa question, et vous savez de quel produit il parle.
- **Liens signés.** Le message pré-rempli n'apparaît que pour un lien émis par la fiche produit. Une adresse
  fabriquée ne pré-remplit rien et ne révèle aucun produit (utile quand certains produits sont réservés à
  certains clients).
- **Textes modifiables** : titre, texte et libellé du bouton, par vue de magasin. Laissés vides, un texte par
  défaut est utilisé.
- **Compatible avec votre thème.** Le bloc garde un nom fixe : un thème peut le déplacer. Le formulaire de
  contact fonctionne tant que son champ de message garde l'id `comment`.
- **Traduit** en anglais et en français. **Tests unitaires** inclus.

## Installation

```bash
bin/magento maintenance:enable
composer require "maxcode/module-product-question:*"
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento setup:static-content:deploy fr_FR en_US
bin/magento cache:flush
bin/magento maintenance:disable
```

- **Mise à jour** : les mêmes commandes, avec `composer update "maxcode/*"` à la place de la ligne `composer require`.
- Remplacez `fr_FR en_US` par les langues de votre boutique et de son administration.
- Mode développeur : sautez `setup:di:compile` et `setup:static-content:deploy`.

Le module n'a pas de schéma de base de données. Prérequis : Magento Open Source ou Adobe Commerce 2.4.x, PHP 8.2
ou supérieur.

## Utilisation

Allez dans **Stores > Configuration > Maxcode by eBusiness360.fr > Question produit** :

| Réglage | Rôle |
|---|---|
| Afficher le bloc question sur les fiches produit | active ou désactive le bloc |
| Titre, Texte, Libellé du bouton | textes du bloc, par vue de magasin (vide = texte par défaut) |

Ouvrez une fiche produit et cliquez sur le bouton : le formulaire de contact affiche un message du type
*Ma question concerne le produit « Nom » (réf. SKU) :*.

## Pour les développeurs

| Élément | Rôle |
|---|---|
| `view/frontend/layout/catalog_product_view.xml` | le bloc `maxcode.product.question` dans `product.info.main` |
| `view/frontend/layout/contact_index_index.xml` | pré-remplit le champ `comment` du formulaire de contact |
| `ViewModel/ProductQuestion` | réglages, lien et message |
| `Model/LinkSigner` | signe le lien avec la clé de chiffrement du site |

## Journal des modifications

Voir [CHANGELOG.md](CHANGELOG.md).

## Licence et support

Gratuit pour un nombre illimité d'installations Magento que vous possédez ou exploitez. Vous recevez le code
source complet et pouvez l'adapter à vos besoins ; la redistribution est interdite. Voir [LICENSE](LICENSE)
(CLUF des modules gratuits).

Fourni en l'état, **sans engagement de support ni de mise à jour**. Pour toute question et les services payants :
[ebusiness360.fr](https://www.ebusiness360.fr/contact/).
