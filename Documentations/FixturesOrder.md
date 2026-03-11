FixturesOrder.md

Ordre d’exécution des fixtures Doctrine & logique des dépendances
Ce document décrit l’ordre d’exécution des fixtures dans le projet Esportify, ainsi que les dépendances entre elles.
Doctrine ne garantit pas l’ordre de chargement par défaut : c’est getDependencies() qui impose la hiérarchie.

L’objectif est d’assurer que chaque fixture puisse accéder aux références créées par les précédentes.

1. UserFixture
2. PlayerFixture
3. TeamFixture
4. TournamentFixture
5. MatchFixture
6. ScoreFixture
7. PlayerStatFixture

8. UserFixture
   Crée :

les utilisateurs simples

l’utilisateur organisateur (player_organizer)

➡️ Toutes les autres fixtures ont besoin des Users.

2. PlayerFixture (dépend de UserFixture)
   Crée :

les profils joueurs (player_1 à player_9)

le profil joueur de l’organisateur (player_organizer_profile)

➡️ Les équipes, matchs et stats utilisent les Players, pas les Users.

3. TeamFixture (dépend de PlayerFixture)
   Crée :

les équipes (team_1 à team_5)

y ajoute des joueurs (références Player)

➡️ Les matchs ont besoin des équipes.

4. TournamentFixture (dépend de UserFixture)
   Crée :

les tournois (tournament_1 à tournament_3)

définit l’organisateur (référence User)

➡️ Les matchs appartiennent à un tournoi.

5. MatchFixture
   (dépend de PlayerFixture, TeamFixture, TournamentFixture)

Crée :

les matchs (match_1 à match_6)

arbitre = player_organizer_profile

équipes = team_X

tournoi = tournament_X

➡️ Les scores ont besoin des matchs.

6. ScoreFixture (dépend de MatchFixture)
   Crée :

les scores des équipes A et B pour chaque match

➡️ Les stats joueurs ne dépendent pas des scores, mais des joueurs.

7. PlayerStatFixture (dépend de PlayerFixture)
   Crée :

les statistiques individuelles des joueurs

y compris celles du joueur organisateur

🔗 Schéma visuel des dépendances
Code
UserFixture
↓
PlayerFixture
↓
TeamFixture
↓
TournamentFixture
↓
MatchFixture
↓
ScoreFixture
↓
PlayerStatFixture
📝 Notes importantes
Ne jamais utiliser une référence avant qu’elle ne soit créée.

Toujours déclarer getDependencies() dès qu’une fixture utilise getReference().

Les références User ≠ Player :

player_organizer → User

player_organizer_profile → Player

🎯 Conclusion
Ce fichier garantit que toute personne lisant ton projet comprend immédiatement :

la structure logique de tes données

l’ordre d’exécution des fixtures

la cohérence entre User, Player, Team, Match, Score, Stat
