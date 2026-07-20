# Travaux effectués

## Version 1 (tag v1)

### Étudiant 1

- Mise en place du projet CodeIgniter 4 avec SQLite
- Configuration de la base de données SQLite
- Création des tables : prefixes, operation_types, fee_scales, clients, transactions
- Création du fichier base.sql avec création des tables et données initiales
- Création du seeder DatabaseSeeder
- Modèles : PrefixModel, OperationTypeModel, FeeScaleModel, ClientModel, TransactionModel
- Contrôleurs opérateur : Dashboard, Prefixes, Operations, Gains, Clients
- Vues opérateur : dashboard, prefixes, operations, gains, clients
- Layout Bootstrap 5 avec navigation
- Routes pour le panneau opérateur
- Gestion des préfixes (CRUD + activation/désactivation)
- Gestion des barèmes de frais par type d'opération (CRUD)
- Situation des gains via frais
- Situation des comptes clients
- Tableau de bord avec résumé (clients, solde total, gains)
