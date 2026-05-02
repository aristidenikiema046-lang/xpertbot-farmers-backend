XpertBot Farmers Market - Backend API📌 

À propos du projetCe projet est le backend d'une plateforme de gestion de crédit agricole pour les points de vente (POS) en Côte d'Ivoire. Il permet de gérer les fermiers, de traiter les ventes à crédit avec intérêts et d'assurer le remboursement des dettes via un système FIFO (First In, First Out).  

🚀 Fonctionnalités clésGestion des Fermiers : Suivi des profils et des limites de crédit.  Ventes & Transactions : Gestion des paiements en espèces et à crédit avec calcul d'intérêts.  Logique FIFO : Remboursement automatique des dettes les plus anciennes en premier.  Authentification API : Sécurisée via Laravel Sanctum.  Architecture REST : Endpoints structurés et réponses JSON normalisées.  

🛠️ Stack TechniqueFramework : Laravel 10+  Langage : PHP 8.1+  Base de données : MySQLAuth : Laravel Sanctum  

1.📥 InstallationCloner le dépôtBashgit clone https://github.com/aristidenikiema046-lang/xpertbot-farmers-backend.git
cd xpertbot-farmers-backend

2.Installer les dépendancesBashcomposer install

3.ConfigurationBashcp .env.example .env
php artisan key:generate

Configurez vos accès base de données dans le fichier .env.

4.Migrations et Seeders (Important pour les tests de XpertBot)Bashphp artisan migrate --seed


5.Lancer le serveurBashphp artisan serve --host=0.0.0.0

📄 Documentation APILa collection Postman complète est disponible dans le dossier /docs du projet pour tester tous les endpoints (Auth, Farmers, Transactions, Repayments).  