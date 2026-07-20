# Travaux effectués

## Version 1 (tag v1)

### ETU004128

- Mise en place du projet CodeIgniter 4 avec SQLite
- Configuration de la base de données SQLite
- Création des tables : prefixes, operation_types, fee_scales, clients, transactions
- Création du fichier base.sql avec création des tables et données initiales
- Création du seeder DatabaseSeeder
- Modèles : PrefixModel, OperationTypeModel, FeeScaleModel, ClientModel, TransactionModel
- Contrôleurs opérateur : Dashboard, Prefixes, Operations, Gains, Clients
- Vues opérateur : dashboard, prefixes, operations, gains, clients
- Routes pour le panneau opérateur
- Gestion des préfixes (CRUD + activation/désactivation)
- Gestion des barèmes de frais par type d'opération (CRUD)
- Situation des gains via frais
- Situation des comptes clients
- Tableau de bord avec résumé (clients, solde total, gains)

### ETU003923

- Création de la layout client (app/Views/layout/client.php) avec navigation Bootstrap
- Contrôleur Client\Auth : auto-login par numéro de téléphone à 10 chiffres
    - Si le client n'existe pas, création automatique avec solde = 0
    - Session client_id, client_phone, client_name
    - Déconnexion
- Contrôleur Client\Dashboard :
    - Tableau de bord : affichage du solde, 5 dernières transactions
    - Dépôt (crédit instantané)
    - Retrait (débit + calcul des frais via fee_scales)
    - Transfert vers un autre client (débit pour l'envoyeur + frais, crédit pour le receveur)
    - Historique complet des transactions
    - Mise à jour du nom du client
- Vues client : login, dashboard, depot, retrait, transfert, historique
- Routes client dans app/Config/Routes.php
- Modification CSS avec palette unifiée via variable CSS

## Version 2 (tag v2)

### ETU004128

- Distinction des préfixes : type `own` (033, 037 — notre opérateur) et `other` (034, 038 — autres opérateurs)
- Table `settings` et modèle `SettingModel` pour la configuration de la commission % sur transferts externes
- Colonnes `commission`, `recipient_phone`, `is_external` sur la table `transactions`
- Connexion client limitée aux préfixes de notre opérateur (033, 037)
- Transferts internes (033/037) et transferts vers autres opérateurs (034/038) avec calcul de commission
- Page barèmes : configuration du pourcentage de commission inter-opérateurs
- Page gains : séparation gains opérateur / autres opérateurs (frais + commissions)
- Situation des montants à envoyer vers les autres opérateurs (par préfixe)
- Mise à jour de `base.sql` et `DatabaseSeeder`

### ETU003923

- Mise à jour du formulaire de transfert client (indication préfixes internes/externes)
- Adaptation de la logique de transfert dans `Client\Dashboard` pour les opérateurs externes
- Option "Offrir les frais de retrait" lors d'un transfert (frais de retrait ajoutés au montant que reçoit le destinataire)
- Transfert multiple : envoi d'un même montant divisé vers plusieurs destinataires (2-10)
- Interface à choix unique entre envoi simple et envoi multiple dans la page transfert
- Affichage dynamique des frais et montants sur le formulaire de transfert (JS)