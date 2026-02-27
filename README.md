# 🎮 Esportify – Backend Symfony

Esportify est une plateforme e‑sport permettant de gérer des tournois, des équipes, des brackets, des rounds, des matchs et des scores détaillés.  
Ce projet est développé avec **Symfony 7**, **Doctrine ORM**, et une architecture pensée pour être scalable, propre et professionnelle.

---

## 🚀 Fonctionnalités principales

### 🏆 Gestion des tournois
- Création et gestion des tournois
- Système d’inscription via l’entité `Registration`
- Bracket automatique via `Bracket` → `Round` → `GameMatch`

### 🧩 Bracket & Matchmaking
- Structure complète : Tournament → Bracket → Round → GameMatch
- Gestion des matchs, équipes, statuts et résultats

### 📊 Scores & Statistiques
- Entité `Score` dédiée pour gérer :
  - scores par map
  - kills / deaths / assists
  - historique des performances
- Affichage futur des stats dans les profils

### 👥 Équipes & Utilisateurs
- Gestion des équipes
- Association aux tournois via `Registration`
- Historique des scores et matchs

---

## 🛠️ Technologies utilisées

- **Symfony 7**
- **PHP 8.2+**
- **Doctrine ORM**
- **MySQL / MariaDB**
- **Docker (optionnel)**
- **Composer**

---

## 🗂️ Architecture des entités

### Entités principales :
- `User`
- `Team`
- `Tournament`
- `Registration`
- `Bracket`
- `Round`
- `GameMatch`
- `Score`

### Relations clés :
- Tournament ↔ Registration (OneToMany / ManyToOne)
- Team ↔ Registration (OneToMany / ManyToOne)
- Tournament ↔ Bracket (OneToOne)
- Bracket ↔ Round (OneToMany)
- Round ↔ GameMatch (OneToMany)
- GameMatch ↔ Score (OneToMany)
- Team ↔ Score (OneToMany)

---

## 🧪 Installation

```bash
git clone https://github.com/<ton-user>/<ton-repo>.git
cd <ton-repo>
composer install
symfony server:start
🗄️ Base de données
bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
👩‍💻 Développé par Marina
Backend developer – passionnée par la modélisation, les architectures propres et l’e‑sport.


