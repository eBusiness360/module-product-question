# Changelog — Maxcode_ProductQuestion

Toutes les évolutions notables du module sont consignées ici.
Format : [Keep a Changelog](https://keepachangelog.com/fr/1.0.0/), versionnage [SemVer](https://semver.org/lang/fr/).

## [1.0.4] - 2026-12-30 — Nom de l'onglet de configuration

### Modifié
- L'onglet de configuration s'appelle « Maxcode by eBusiness360.fr », comme dans les autres modules Maxcode.
- Documentation : mêmes commandes d'installation et de mise à jour que les autres modules Maxcode.

## [1.0.3] - 2026-12-18 — Maxcode Core installé avec le module

### Modifié
- `maxcode/module-core` (^1.0.11) est requis par composer et `Maxcode_Core` figure dans la `sequence` du module : Maxcode Core est toujours installé avec lui. Aucun changement de code.

## [1.0.2] — 2026-11-20

### Modifié
- Documentation : badge de version Packagist dans le README. Aucun changement de code.

## [1.0.1] - 2026-11-19

### Corrigé
- Le fichier `LICENSE` est désormais le CLUF des modules gratuits (la version 1.0.0 contenait par erreur le texte de la licence payante, alors que le module est gratuit).

## [1.0.0] - 2026-10-28 — Bloc « une question sur ce produit ? »

### Ajouté
- Bloc en bas de la colonne d'achat de la fiche produit : titre, texte et bouton vers le formulaire de contact.
- Le formulaire de contact s'ouvre avec le début du message déjà rédigé (nom et référence du produit).
  Le lien est signé (clé de chiffrement du site) : une adresse fabriquée ne pré-remplit rien et ne révèle
  aucun produit.
- Réglages (Stores > Configuration > MAXCODE > Question produit) : activation, titre, texte et libellé du
  bouton, par vue de magasin. Chaînes françaises embarquées dans `i18n/fr_FR.csv`.
- Documentation embarquée (`README.md`, `README.fr.md`), affichée par Maxcode_Core dans l'administration.
- Déclaration pour Maxcode_Core (`etc/adminhtml/di.xml`) : bloc « À propos » en haut de la page de configuration.
  Sans dépendance : si Maxcode_Core est absent, elle est ignorée.
