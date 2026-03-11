Architecture générale du backend

Le backend d’Esportify est construit en Symfony et suit une architecture en couches claire : contrôleurs, services, entités Doctrine et couche de persistance SQL. L’application expose une API et des routes web organisées par domaine fonctionnel : authentification, gestion des joueurs et équipes, tournois/matchs, notifications et newsletter.

Couche présentation (Controllers)  
Les contrôleurs Symfony sont spécialisés par contexte métier :
SecurityController (login/logout), ResetPasswordController, RegistrationController, contrôleurs métier (players, teams, tournaments, matches), NotificationController et NewsletterController.
Chaque contrôleur se limite à :

recevoir la requête HTTP,

déléguer la logique métier aux services ou au modèle,

retourner une réponse (JSON ou rendu Twig).

Couche métier (Services)  
La logique transversale est centralisée dans des services dédiés, injectés par constructeur (DI Symfony).
Un service clé est AuditLogger, chargé d’enregistrer les actions sensibles et métier (connexion, reset de mot de passe, inscription newsletter, confirmation, désinscription, etc.).
L’authentification est gérée par un LoginFormAuthenticator personnalisé, qui contrôle la validité de l’utilisateur (email, vérification, mot de passe) et journalise les connexions réussies.

Couche données (Entités & Doctrine ORM)  
Les données sont modélisées via des entités Doctrine (User, Player, Team, Tournament, Match, Notification, Newsletter, etc.) mappées sur une base MySQL.
Les relations (OneToMany, ManyToMany…) assurent la cohérence entre joueurs, équipes et tournois.
L’entité Newsletter gère le cycle de vie d’un abonné (email, date d’inscription, confirmation, token, désinscription).
Les contraintes (unicité de l’email, clés étrangères, dates) garantissent l’intégrité des données.

Sécurité & gestion des comptes  
L’authentification repose sur le système de sécurité Symfony (firewalls, authenticator).
Le backend implémente :

inscription avec vérification d’email,

connexion via formulaire,

réinitialisation de mot de passe (token sécurisé),

rôles (ex. ROLE_USER, ROLE_ADMIN) pour protéger les routes sensibles (espace admin, gestion des tournois, etc.).

Audit & traçabilité  
Le service AuditLogger enregistre les événements importants :

sécurité : login, reset password, confirmation de compte,

newsletter : demande d’inscription, confirmation, désinscription,

actions métier (créations/modifications/suppressions selon les besoins).
Les logs sont structurés (type d’événement, utilisateur, horodatage, contexte) afin de faciliter le suivi, le diagnostic et la conformité.

Newsletter & communication  
Le module newsletter repose sur l’entité Newsletter et des routes dédiées :

inscription (/api/newsletter/subscribe) avec double opt‑in (envoi d’un email de confirmation contenant un token),

confirmation (/newsletter/confirm/{token}),

désinscription (/newsletter/unsubscribe/{email}),

vue admin (/admin/newsletter) pour consulter les abonnés.
L’envoi d’emails utilise les TemplatedEmail de Symfony et des templates Twig.

En résumé, le backend Esportify s’appuie sur une architecture modulaire, sécurisée et traçable, adaptée à une plateforme e‑sport : chaque domaine fonctionnel est isolé, la sécurité et l’audit sont intégrés dès la conception, et la couche de données SQL est structurée pour supporter l’évolution future (front, dashboard admin, analytics).
