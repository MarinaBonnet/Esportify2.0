📘 Module Media — Documentation Technique

🎯 Objectif du module

Le module Media a pour rôle de gérer l’ensemble des fichiers images utilisés dans l’application Esportify :

avatars des joueurs

logos des équipes

bannières des tournois

Il fournit une architecture propre, scalable et maintenable, permettant :

l’upload sécurisé des fichiers

la compression automatique

la génération de miniatures

le stockage organisé par type

la suppression propre (fichier + miniature + relation)

l’accès simplifié aux URLs publiques

🧱 1. Architecture générale

Le module repose sur trois composants principaux :

1.1. Entité Media
Elle représente un fichier stocké dans le système.

Champs principaux :

fileName : nom du fichier final (WebP)

originalName : nom d’origine envoyé par l’utilisateur

mimeType : type MIME final (image/webp)

size : taille du fichier compressé

path : chemin absolu du fichier sur le serveur

thumbnailPath : chemin de la miniature générée

type : type logique (avatar, logo, banner)

relations :

player (avatar)

team (logo)

tournament (banner)

Méthodes utilitaires :

getUrl() : retourne l’URL publique du fichier

getThumbnailUrl() : retourne l’URL publique de la miniature

1.2. Service MediaUploader
Responsable de :

l’upload du fichier

la conversion automatique en WebP

la compression adaptative

la génération d’une miniature

l’enregistrement des chemins dans l’entité Media

le rangement dans des dossiers dédiés (avatars/, logos/, banners/)

1.3. Service MediaRemover
Responsable de :

la suppression du fichier WebP

la suppression de la miniature

utilisé par le MediaController

1.4. MediaController
Responsable de :

l’upload via formulaire

la suppression d’un média

la dissociation automatique des entités liées (Player, Team, Tournament)

🧩 2. Fonctionnement détaillé

2.1. Upload d’un fichier

Lorsqu’un utilisateur envoie une image :

Le fichier est déplacé dans un dossier selon son type :

uploads/media/avatars/

uploads/media/logos/

uploads/media/banners/

Le fichier original est converti en WebP pour réduire la taille.

Une compression adaptative est appliquée :

5 Mo → qualité 60

2 Mo → qualité 75

< 2 Mo → qualité 85

Une miniature WebP est générée (300×300).

L’original est supprimé pour économiser de l’espace.

Une entité Media est créée et retournée au contrôleur.

2.2. Suppression d’un fichier
Lorsqu’un média est supprimé :

Le fichier WebP est supprimé du disque

La miniature est supprimée

Les relations sont nettoyées :

player.avatar = null

team.logo = null

tournament.banner = null

L’entité Media est supprimée de la base

Ce processus garantit une suppression propre, sans fichiers orphelins, et sans incohérences en base.

🖼️ 3. Gestion des URLs

L’entité Media expose deux méthodes :

3.1. getUrl()
Retourne l’URL publique du fichier WebP.

3.2. getThumbnailUrl()
Retourne l’URL publique de la miniature.

Ces méthodes permettent d’afficher les images dans Twig ou dans une API sans manipuler les chemins système.

🧪 4. Sécurité et bonnes pratiques

Le module respecte plusieurs bonnes pratiques :

Validation du type MIME (via Symfony Form)

Conversion systématique en WebP pour éviter les formats dangereux

Suppression automatique des fichiers pour éviter les fuites de stockage

Dossiers séparés pour une meilleure organisation

Aucune logique de chemin dans les templates (grâce à getUrl())

🚀 5. Avantages pour l’application

Performance : WebP + compression = chargements rapides

Stockage optimisé : fichiers légers, miniatures compactes

Clarté : architecture simple et lisible

Scalabilité : ajout facile de nouveaux types de médias

Professionnalisme : module complet, propre, structuré
