# 🏥 Gestion des Bordereaux Hospitaliers (Gestion_BAF)

[![PHP Version](https://img.shields.io/badge/PHP-8.0%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0%2B-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Tailwind CSS](https://img.shields.io/badge/TailwindCSS-v3.0-38B2AC?logo=tailwind-css&logoColor=white)](https://tailwindcss.com/)
[![PhpSpreadsheet](https://img.shields.io/badge/PhpSpreadsheet-5.7-green?logo=apache)](https://github.com/PHPOffice/PhpSpreadsheet)
[![License](https://img.shields.io/badge/License-Apache_2.0-blue.svg)](LICENSE)

**Gestion_Bordereaux** est une application web d'entreprise en **PHP / MySQL**, conçue pour automatiser, sécuriser et superviser l'intégralité du cycle de vie des **Bordereaux d'Accompagnement et de Facturation (BAF)** au sein des établissements hospitaliers et centres de soins.

Elle résout le défi critique des **délais de forclusion (règle des 45 jours)** auprès des organismes d'assurance maladie (**CNOPS**, **CNSS**, **AMO TADAMON**), élimine les erreurs manuelles de ventilation financière, permet l'import massif de dossiers via tableurs Excel et offre à l'administrateur un **Copilote IA conversationnel** capable d'auditer et d'interroger la base de données en langage naturel.

---

## 📑 Sommaire

1. [Vue d'ensemble & Problématique Métier](#-vue-densemble--problématique-métier)
2. [Comptes d'Accès & Matrice des Rôles](#-comptes-daccès--matrice-des-rôles)
3. [Cartographie des Composants Clés (Où trouver quoi ?)](#-cartographie-des-composants-clés-où-trouver-quoi-)
4. [Guide Complet des Cas d'Utilisation](#-guide-complet-des-cas-dutilisation)
   - [Cas 1 : Authentification et aiguillage sécurisé](#cas-1--authentification-et-aiguillage-sécurisé)
   - [Cas 2 : Importation massive de dossiers patients via Excel](#cas-2--importation-massive-de-dossiers-patients-via-excel)
   - [Cas 3 : Surveillance des délais et alertes de forclusion](#cas-3--surveillance-des-délais-et-alertes-de-forclusion)
   - [Cas 4 : Création et composition d'un bordereau](#cas-4--création-et-composition-dun-bordereau)
   - [Cas 5 : Enregistrement et expédition à l'organisme](#cas-5--enregistrement-et-expédition-à-lorganisme)
   - [Cas 6 : Traitement des retours et motifs de rejet](#cas-6--traitement-des-retours-et-motifs-de-rejet)
   - [Cas 7 : Utilisation du Copilote IA Administrateur](#cas-7--utilisation-du-copilote-ia-administrateur)
   - [Cas 8 : Gestion des comptes utilisateurs (Admin)](#cas-8--gestion-des-comptes-utilisateurs-admin)
   - [Cas 9 : Audit, traçabilité et historique](#cas-9--audit-traçabilité-et-historique)
5. [Structure Technique & Architecture du Projet](#-structure-technique--architecture-du-projet)
6. [Schéma de Données & Relations](#-schéma-de-données--relations)
7. [Guide d'Installation & Déploiement](#-guide-dinstallation--déploiement)
8. [Guide de Dépannage & FAQ](#-guide-de-dépannage--faq)
9. [Sécurité & Recommandations de Production](#-sécurité--recommandations-de-production)
10. [Licence](#-licence)

---

## 🎯 Vue d'ensemble & Problématique Métier

Dans le secteur hospitalier, chaque admission de patient bénéficiant d'une couverture médicale (AMO) génère un dossier de prise en charge et une facture. Ces dossiers doivent être regroupés dans des **bordereaux de transmission** adressés périodiquement aux caisses d'assurance maladie.

### Les défis résolus par l'application :
1. **Risque de forclusion financière** : La législation et les conventions imposent des délais stricts (souvent 45 à 90 jours après la date de sortie). Tout dossier envoyé hors délai est purement et simplement rejeté par l'organisme, causant une perte sèche pour l'hôpital.
2. **Complexité des taux de prise en charge** :
   - **CNOPS** : Taux standard de 80% organisme / 20% part adhérent.
   - **CNSS** : Taux standard de 70% organisme / 30% part adhérent.
   - **AMO TADAMON** : Taux de 100% solidaire.
3. **Erreurs de saisie manuelle** : Remplacer la saisie ligne par ligne par un import Excel instantané avec calcul automatisé des quotes-parts.
4. **Visibilité & Pilotage** : Un tableau de bord dynamique et un assistant IA permettant de détecter instantanément les dossiers à risque avant envoi.

---

## 🔑 Comptes d'Accès & Matrice des Rôles

Le système dispose d'une gestion des autorisations basée sur les rôles (**RBAC**). Des comptes d'essai sont pré-initialisés dans [database.sql](file:///c:/wamp64/www/github_project/database.sql) :

| Identifiant (Email) | Mot de passe | Rôle | Organisme rattaché | Page d'atterrissage | Droits & Périmètre |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **`admin@test.com`** | `admin123` | **`admin`** | *Tous (Global)* | `/admin/dashboard.php` | Accès total : gestion des utilisateurs, statistiques consolidées, tous organismes, audit, réaffectation, et **Copilote IA**. |
| **`admin.principal@test.com`** | `admin123` | **`admin`** | *Tous (Global)* | `/admin/dashboard.php` | Compte administrateur secondaire / secours. |
| **`cnops@test.com`** | `cnops123` | **`user`** | **CNOPS** (ID: 2) | `/user/dashboard.php` | Espace agent dédié CNOPS : import de fichiers Excel CNOPS, édition et validation des bordereaux CNOPS. |
| **`cnss@test.com`** | `cnss123` | **`user`** | **CNSS** (ID: 1) | `/user/dashboard.php` | Espace agent dédié CNSS : import de fichiers Excel CNSS, suivi et validation des bordereaux CNSS. |
| **`agent.cnss@test.com`** | `agent123` | **`user`** | **CNSS** (ID: 1) | `/user/dashboard.php` | Deuxième agent opérationnel CNSS. |

---

## 🗺️ Cartographie des Composants Clés (Où trouver quoi ?)

Pour modifier, configurer ou étendre le projet, voici l'emplacement exact de chaque ressource essentielle :

| Élément recherché | Chemin du fichier / dossier | Description & Utilité |
| :--- | :--- | :--- |
| **Configuration Base de données** | [`config/database.php`](file:///c:/wamp64/www/github_project/config/database.php) | Paramètres de connexion PDO (Hôte, nom de la base `projet`, identifiants MySQL). |
| **Script SQL de démarrage** | [`database.sql`](file:///c:/wamp64/www/github_project/database.sql) | Script DDL complet : création de la base `projet`, des 8 tables et insertion des comptes de test. |
| **Fichier modèle d'import Excel** | [`examples/modele_import_cnops.xlsx`](file:///c:/wamp64/www/github_project/examples/modele_import_cnops.xlsx) | Modèle tableur préformaté avec les 13 colonnes obligatoires pour tester l'importation. |
| **Contrôle d'accès & Sessions** | [`includes/auth.php`](file:///c:/wamp64/www/github_project/includes/auth.php) | Fonctions `requireAdmin()`, `requireUser()`, vérification de session et redirection. |
| **Point d'entrée de connexion** | [`index.php`](file:///c:/wamp64/www/github_project/index.php) | Interface utilisateur de connexion avec Tailwind CSS et SweetAlert2. |
| **API d'authentification** | [`api/login.php`](file:///c:/wamp64/www/github_project/api/login.php) | Endpoint JSON validant l'email/mot de passe et aiguillant selon le rôle (`admin` ou `user`). |
| **Moteur du Copilote IA** | [`api/ai_copilot.php`](file:///c:/wamp64/www/github_project/api/ai_copilot.php) | Backend de l'IA : traitement NLP, requêtes dynamiques SQL, alertes forclusion et actions directes. |
| **Widget UI du Copilote IA** | [`includes/ai_copilot_widget.php`](file:///c:/wamp64/www/github_project/includes/ai_copilot_widget.php) | Fenêtre de chat flottante, repliable et agrandissable avec persistance `sessionStorage`. |
| **Traitement d'importation Excel** | [`import_excel.php`](file:///c:/wamp64/www/github_project/import_excel.php) | Analyse du fichier téléversé via PhpSpreadsheet, conversion des dates et insertion SQL. |
| **Gestion des utilisateurs (Admin)** | [`admin/users.php`](file:///c:/wamp64/www/github_project/admin/users.php) | Interface d'ajout, modification, attribution d'organisme et suppression des comptes. |
| **Suivi des envois & bordereaux** | [`admin/bordereaux_envoi.php`](file:///c:/wamp64/www/github_project/admin/bordereaux_envoi.php) | Tableau de bord hebdomadaire/mensuel des bordereaux expédiés avec filtres de dates. |
| **Journal d'audit** | [`admin/historique.php`](file:///c:/wamp64/www/github_project/admin/historique.php) | Consultation chronologique de toutes les actions enregistrées dans `historique_baf`. |
| **Gabarits d'impression** | [`templates/bordereau_cnops.php`](file:///c:/wamp64/www/github_project/templates/bordereau_cnops.php) | Gabarit HTML/CSS prêt pour l'impression ou la génération de documents officiels. |

---

## 📘 Guide Complet des Cas d'Utilisation

### Cas 1 : Authentification et aiguillage sécurisé
1. Accédez à la racine du projet : `http://localhost/github_project/index.php`.
2. Saisissez votre email et mot de passe (ex: `admin@test.com` / `admin123`).
3. Le formulaire interroge [`api/login.php`](file:///c:/wamp64/www/github_project/api/login.php) en Ajax :
   - Si **Admin** ➔ Redirection automatique vers [`admin/dashboard.php`](file:///c:/wamp64/www/github_project/admin/dashboard.php).
   - Si **Agent** ➔ Redirection automatique vers [`user/dashboard.php`](file:///c:/wamp64/www/github_project/user/dashboard.php) filtré sur son organisme.

---

### Cas 2 : Importation massive de dossiers patients via Excel
L'application supprime la corvée de saisie manuelle grâce au module [`import_excel.php`](file:///c:/wamp64/www/github_project/import_excel.php) :

1. Cliquez sur **Importer un fichier Excel** dans le menu de navigation.
2. Choisissez l'**Organisme** de destination (**CNOPS**, **CNSS**, ou **AMO TADAMON**).
3. Cliquez sur **Parcourir** et sélectionnez votre fichier `.xlsx` ou `.xls`. 
   > 💡 *Vous pouvez utiliser le fichier modèle : [`examples/modele_import_cnops.xlsx`](file:///c:/wamp64/www/github_project/examples/modele_import_cnops.xlsx).*
4. Cliquez sur **Lancer l'importation**.
5. **Comportement du système :**
   - Le script lit le tableur avec PhpSpreadsheet.
   - Il valide la présence de l'*Index Patient* (colonne 1) et de la *Référence Facture* (colonne 10).
   - Il convertit les formats de dates Excel (`convertExcelDate`) et calcule le délai écoulé.
   - Il insère ou actualise les dossiers dans la table `patients_cnops` avec `ON DUPLICATE KEY UPDATE` (aucun doublon créé).
   - Il crée automatiquement un bordereau initial regroupant ces dossiers.
6. La page [`import_result.php`](file:///c:/wamp64/www/github_project/import_result.php) s'affiche avec le nombre total de dossiers importés avec succès, les éventuelles erreurs et les montants consolidés.

#### Format attendu des colonnes Excel (13 colonnes) :
```
[Col 1]  Index Patient       (Ex: PAT-1001)
[Col 2]  Nom Adhérent        (Ex: BENANI KARIM)
[Col 3]  Nom Bénéficiaire    (Ex: BENANI KARIM)
[Col 4]  Affiliation         (Ex: AFF-884920)
[Col 5]  Immatriculation     (Ex: IMM-10492)
[Col 6]  Date Entrée         (Ex: 2026-06-01)
[Col 7]  Date Sortie         (Ex: 2026-06-05)
[Col 8]  Service Entrée      (Ex: Médecine Interne)
[Col 9]  Service Sortie      (Ex: Médecine Interne)
[Col 10] Référence Facture   (Ex: FAC-2026-001)
[Col 11] Montant Total       (Ex: 4500.00)
[Col 12] Montant Organisme   (Ex: 3600.00)
[Col 13] Part Adhérent       (Ex: 900.00)
```

---

### Cas 3 : Surveillance des délais et alertes de forclusion
Le système calcule dynamiquement le nombre de jours écoulés depuis la date de sortie du patient :
$$\text{Délai (jours)} = \text{Date du jour} - \text{Date de sortie}$$

Un badge visuel est automatiquement assigné à chaque dossier :
- 🟢 **`normal` (Délai < 30 jours)** : Traitement régulier, aucun risque.
- 🟡 **`alerte_45` (30 à 45 jours)** : Attention requise, le dossier doit être intégré dans un bordereau rapidement.
- 🔴 **`risque_retard` (45 à 60 jours)** : Risque imminent de rejet pour dépassement de délai.
- 🟣 **`risque_rejet` (> 60 jours)** : Dossier forclos, intervention urgente obligatoire.

---

### Cas 4 : Création et composition d'un bordereau
1. Dans la liste des dossiers ou depuis la page [`bordereau.php`](file:///c:/wamp64/www/github_project/bordereau.php), cliquez sur **Créer un Bordereau**.
2. Renseignez l'organisme, le type de prestation (ex: Hospitalisation, Soins ambulatoires) et l'exercice comptable (ex: `2026`).
3. Cochez les dossiers patients à intégrer dans ce lot.
4. Le système génère automatiquement un **numéro de bordereau unique** (ex: `BOR-2026-CNOPS-001`) et calcule :
   - Le nombre total de dossiers associés.
   - La somme des montants totaux.
   - La part globale prise en charge par l'organisme.
   - Le reste à charge total des adhérents.
5. Cliquez sur **Enregistrer le bordereau** (le statut initial passe à `brouillon` ou `enregistre`).

---

### Cas 5 : Enregistrement et expédition à l'organisme
Une fois le bordereau physique ou électronique prêt à être acheminé vers la CNOPS ou la CNSS :
1. Rendez-vous sur la liste des bordereaux ([`bordereaux_list.php`](file:///c:/wamp64/www/github_project/bordereaux_list.php)) ou le détail d'un bordereau ([`bordereau_view.php`](file:///c:/wamp64/www/github_project/bordereau_view.php)).
2. Cliquez sur **Marquer comme Envoyé** ou modifiez la **Date d'envoi** ([`update_date_envoi.php`](file:///c:/wamp64/www/github_project/update_date_envoi.php)).
3. Saisissez la date effective d'expédition.
4. Le statut passe à `envoye`.
5. Tous les dossiers patients associés basculent automatiquement à l'état `envoye`.

---

### Cas 6 : Traitement des retours et motifs de rejet
Lorsque l'organisme d'assurance transmet son état liquidatif de règlement :
1. Ouvrez le bordereau concerné.
2. Si le bordereau est réglé : passez le statut à **`accepte`**.
3. Si le bordereau comporte des anomalies ou est rejeté :
   - Passez le statut à **`rejete`** via [`update_statut_bordereau.php`](file:///c:/wamp64/www/github_project/update_statut_bordereau.php).
   - Renseignez obligatoirement le **motif de rejet** (ex: *Dépassement du délai de 45 jours*, *Pièce justificative manquante*, *Erreur d'immatriculation*).
4. Cette information est tracée dans `historique_baf` et apparaît immédiatement en alerte dans le tableau de bord de l'administrateur.

```mermaid
stateDiagram-v2
    [*] --> Brouillon : Création manuelle ou post-import
    Brouillon --> Enregistre : Validation de la composition
    Enregistre --> Envoye : Saisie de la date d'envoi
    Envoye --> Accepte : Accord & Paiement de l'organisme
    Envoye --> Rejete : Rejet avec motif obligatoire
    Rejete --> [*]
    Accepte --> [*]
```

---

### Cas 7 : Utilisation du Copilote IA Administrateur
L'administrateur dispose d'un assistant conversationnel intelligent via [`includes/ai_copilot_widget.php`](file:///c:/wamp64/www/github_project/includes/ai_copilot_widget.php) et [`api/ai_copilot.php`](file:///c:/wamp64/www/github_project/api/ai_copilot.php) :

1. Connectez-vous en tant qu'administrateur (`admin@test.com`).
2. Cliquez sur l'icône ronde bleue **Copilote IA** en bas à droite de l'écran.
3. Le volet s'ouvre. Vous pouvez poser des questions en langage naturel, par exemple :
   - 💬 *« Donne-moi les statistiques générales des bordereaux »*
   - 💬 *« Quels sont les bordereaux en attente pour la CNOPS ? »*
   - 💬 *« Y a-t-il des dossiers à risque de rejet ou en retard ? »*
   - 💬 *« Quel est le montant total des rejets ce mois-ci ? »*
4. **Fonctionnalités avancées du Copilote :**
   - **Liens cliquables instantanés** : Le Copilote renvoie des raccourcis vers chaque bordereau qui s'ouvrent dans le même onglet sans recharger l'ensemble.
   - **Persistance de conversation** : Votre historique de discussion reste conservé lors de vos navigations d'une page à l'autre grâce au `sessionStorage`.
   - **Bouton Agrandir / Réduire** : Permet d'étendre la fenêtre du chat pour une lecture confortable des grands tableaux de synthèse.

---

### Cas 8 : Gestion des comptes utilisateurs (Admin)
Accessible uniquement à l'administrateur via [`admin/users.php`](file:///c:/wamp64/www/github_project/admin/users.php) :
- **Créer un utilisateur** : Nom, prénom, email professionnel, mot de passe initial, rôle (`admin` ou `user`) et organisme de rattachement.
- **Modifier un profil** : Changer l'organisme d'un agent ou réinitialiser un accès.
- **Supprimer un compte** en toute sécurité.

---

### Cas 9 : Audit, traçabilité et historique
Toutes les actions sensibles (création de bordereau, changement de statut, modification de montant, import Excel) appellent automatiquement la fonction `logHistoryAction()` définie dans [`includes/history.php`](file:///c:/wamp64/www/github_project/includes/history.php) :
- Enregistrement de : date/heure exacte, nom de l'utilisateur, organisme, numéro du bordereau concerné, type d'action et description textuelle détaillée.
- Consultation depuis [`admin/historique.php`](file:///c:/wamp64/www/github_project/admin/historique.php) avec filtres par organisme et recherche textuelle.

---

## 🗄️ Schéma de Données & Relations

La base de données MySQL **`projet`** s'articule autour de 8 tables interconnectées :

```
       +------------------+             +--------------------+
       |    organismes    | 1         * |    utilisateurs    |
       +------------------+-------------+--------------------+
       | id_organisme(PK) |             | id_utilisateur(PK) |
       | nom_organisme    |             | id_organisme (FK)  |
       | taux_prise_charge|             | role (admin/user)  |
       +------------------+             +--------------------+
                 | 1                              | 1
                 |                                |
                 | *                              | *
       +------------------+             +--------------------+
       |    bordereaux    | *         1 |   imports_excel    |
       +------------------+-------------+--------------------+
       | id_bordereau(PK) |             | id_import (PK)     |
       | numero_bordereau |             | nom_fichier        |
       | montant_total    |             | nombre_patients    |
       | statut           |             +--------------------+
       +------------------+                       | 1
                 | 1                              |
                 |                                | *
                 | *                    +--------------------+
       +------------------+             |   patients_cnops   |
       | bordereau_lignes | *         1 +--------------------+
       +------------------+-------------| id_patient (PK)    |
       | id_ligne (PK)    |             | index_patient      |
       | id_bordereau(FK) |             | reference_facture  |
       | id_patient (FK)  |             | date_sortie/delai  |
       | statut_delai     |             | montant_total      |
       +------------------+             +--------------------+
```

---

## 💻 Guide d'Installation & Déploiement

### Option A : Déploiement sous WampServer (Windows)

1. **Emplacement du projet :**
   Déposez le dossier du projet dans le répertoire web de WampServer :
   ```
   C:\wamp64\www\github_project
   ```
2. **Démarrage des services :**
   Lancez WampServer et assurez-vous que l'icône dans la barre des tâches est verte (Apache et MySQL actifs).
3. **Création & Import de la base de données :**
   - Ouvrez **phpMyAdmin** sur `http://localhost/phpmyadmin`.
   - Cliquez sur **Importer** et sélectionnez le fichier [database.sql](file:///c:/wamp64/www/github_project/database.sql).
   - Le script crée la base `projet`, les tables et les comptes de test.
4. **Vérification de la configuration :**
   Ouvrez [config/database.php](file:///c:/wamp64/www/github_project/config/database.php) et confirmez les identifiants :
   ```php
   $host     = "localhost";
   $db_name  = "projet";
   $username = "root";
   $password = ""; // vide par défaut sous WAMP
   ```
5. **Accès à l'application :**
   Ouvrez votre navigateur à l'adresse :
   👉 **`http://localhost/github_project`**

---

### Option B : Déploiement sous Linux / Apache / Nginx

```bash
# 1. Cloner le projet dans le dossier web
cd /var/www/html
git clone https://github.com/elb-amn/Gestion_Bordereaux.git projet
cd projet

# 2. Importer la base de données MySQL
mysql -u root -p < database.sql

# 3. Ajuster les permissions de lecture/écriture
sudo chown -R www-data:www-data /var/www/html/projet
sudo chmod -R 755 /var/www/html/projet

# 4. Configurer la connexion dans config/database.php avec vos accès MySQL
nano config/database.php
```

---

## 🛠️ Guide de Dépannage & FAQ

#### Q1 : Erreur `SQLSTATE[HY000] [1049] Unknown database 'projet'`
> **Cause :** La base de données `projet` n'a pas encore été importée dans MySQL.  
> **Solution :** Ouvrez phpMyAdmin ou votre console MySQL et exécutez le script [database.sql](file:///c:/wamp64/www/github_project/database.sql).

#### Q2 : Erreur `Call to undefined function PhpOffice\PhpSpreadsheet\...`
> **Cause :** L'extension PHP `zip` ou `gd` est désactivée dans WAMP.  
> **Solution :** Cliquez gauche sur l'icône WampServer ➔ **PHP** ➔ **Extensions PHP** ➔ Cochez `php_zip`, `php_gd` et `php_mbstring`, puis redémarrez les services.

#### Q3 : Le Copilote IA ne répond pas ou indique `Accès refusé`
> **Cause :** Le Copilote IA est restreint aux comptes ayant le rôle `admin`.  
> **Solution :** Assurez-vous d'être connecté avec le compte `admin@test.com` ou un utilisateur ayant le rôle `admin`.

#### Q4 : Problème d'encodage des caractères accentués (é, è, à)
> **Solution :** La base de données et la connexion PDO utilisent `utf8mb4`. Assurez-vous que les fichiers importés via Excel soient enregistrés au format `.xlsx` standard.

---

## 🛡️ Sécurité & Recommandations de Production

1. **Mots de passe réels** : Remplacez immédiatement les mots de passe par défaut de test (`admin123`, `cnops123`, `cnss123`).
2. **Hachage en production** : Activez le hachage sécurisé dans `api/login.php` et `admin/users.php` via `password_hash($pwd, PASSWORD_BCRYPT)` et `password_verify()`.
3. **Environnement PHP** : Dans `php.ini`, passez `display_errors = Off` et `log_errors = On` pour ne pas afficher les détails de requêtes ou d'exceptions aux utilisateurs finaux.
4. **Protection du dossier `config/`** : Placez une règle d'interdiction directe (`Deny from all`) dans un fichier `.htaccess` ou dans la configuration du VirtualHost Apache.

---

## 📄 Licence

Ce projet est sous licence **Apache 2.0** — consultez le fichier [LICENSE](file:///c:/wamp64/www/github_project/LICENSE) pour plus de détails.
