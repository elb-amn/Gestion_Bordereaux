# 📄 RAPPORT DE PROJET DE FIN DE CYCLE (PFE)

---

### **ÉCOLE SUPÉRIEURE DE MANAGEMENT, DE TÉLÉCOMMUNICATIONS ET D'INFORMATIQUE (SUP MTI)**
#### **Licence en Ingénierie des Systèmes Informatiques (ISI)**
**Année Académique : 2025 - 2026**

---

# 🎓 DÉVELOPPEMENT ET ENHANCEMENT D'UNE APPLICATION WEB POUR LA GESTION ET LE SUIVI ANALYTIQUE DES BORDEREAUX HOSPITALIERS AU SEIN DU BUREAU D'ADMISSION ET DE FACTURATION (BAF)

**Réalisé par :** [Votre Nom & Prénom]  
**Encadrant Pédagogique :** M. ZELLOU Ahmed  
**Encadrante Professionnelle :** Mme. BOURASS Amal  
**Organisme d'Accueil :** Centre Hospitalier Universitaire (CHU) Mohammed VI – Centre d'Oncologie Hassan II (Oujda)

---

## 📑 TABLE DES MATIÈRES

1. [Dédicace & Remerciements](#-dédicace--remerciements)
2. [Résumé (Français) & Abstract (English)](#-résumé--abstract)
3. [Introduction Générale](#-introduction-générale)
4. [Chapitre I : Contexte du Projet & Étude de l'Existant](#-chapitre-i--contexte-du-projet--étude-de-lexistant)
   - 1.1 Présentation de l'organisme d'accueil (CHU Mohammed VI & Centre d'Oncologie Hassan II)
   - 1.2 Le Bureau d'Admission et de Facturation (BAF) & Service SAAE
   - 1.3 Étude du système existant et limites identifiées
   - 1.4 Solution proposée & Objectifs du projet
   - 1.5 Cahier des charges (Besoins Fonctionnels & Non Fonctionnels)
   - 1.6 Contraintes techniques & Planning Prévisionnel
5. [Chapitre II : Analyse et Conception (UML & Merise)](#-chapitre-ii--analyse-et-conception-uml--merise)
   - 2.1 Identification des Acteurs du système
   - 2.2 Diagramme de Cas d'Utilisation UML
   - 2.3 Modèle Conceptuel des Données (MCD) & Modèle Logique (MLD)
   - 2.4 Diagrammes de Séquence UML (Importation, Édition, Génération)
6. [Chapitre III : Réalisation, Architecture et Nouvelles Fonctionnalités](#-chapitre-iii--réalisation-architecture-et-nouvelles-fonctionnalités)
   - 3.1 Environnement et Outils de Développement
   - 3.2 Architecture Logicielle du Projet (3 Tiers & Arborescence)
   - 3.3 Présentation des Interfaces et des Améliorations Apportées
     - A. Interface de Connexion & Sécurité des Accès
     - B. Espace Administrateur & Design des Cartes d'Organismes (CNOPS, CNSS, AMO TADAMON)
     - C. Tableaux de Bord Utilisateurs & Graphiques Analytiques Interactifs (Chart.js)
     - D. Correcteur Synthétique des Délais et Risques Dossiers
     - E. Nouveau Module d'Édition et de Modification des Bordereaux en Temps Réel
     - F. Module d'Importation Excel & Algorithme de Découpage Automatique
     - G. Impression PDF & Bordereau d'Envoi Hebdomadaire
7. [Conclusion Générale & Perspectives](#-conclusion-générale--perspectives)

---

## 💙 DÉDICACE & REMERCIEMENTS

### Dédicace
*Je dédie ce travail à mes chers parents pour leur soutien inconditionnel, leur amour et leurs sacrifices tout au long de mes études, ainsi qu'à ma famille et mes amis pour leur présence encourageante.*

### Remerciements
*Je tiens tout d'abord à exprimer ma profonde gratitude à ALLAH le Tout-Puissant pour la force et la santé accordées durant la réalisation de ce projet.*

*J'adresse mes remerciements les plus sincères à mon encadrant pédagogique, **Monsieur Ahmed ZELLOU**, pour son accompagnement, ses conseils avisés et sa rigueur scientifique.*

*Mes remerciements s'adressent également à mon encadrante professionnelle, **Madame Amal BOURASS**, pour son accueil chaleureux au sein du Bureau d'Admission et de Facturation (BAF), sa disponibilité et ses explications précieuses du métier hospitalier.*

*Enfin, je remercie le corps professoral et administratif de **SUP MTI** pour la qualité de la formation dispensée.*

---

## 📝 RÉSUMÉ & ABSTRACT

### Résumé (Français)
Ce projet de fin d'études porte sur la conception, le développement et l'optimisation d'une application web destinée à l'automatisation, la gestion et l'analyse décisionnelle des bordereaux hospitaliers au sein du Bureau d'Admission et de Facturation (BAF) du Centre d'Oncologie Hassan II (CHU Mohammed VI d'Oujda).

L'application permet d'importer des fichiers Excel contenant les informations des patients et des factures, d'extraire automatiquement les données requises, d'évaluer les délais de sortie afin de détecter les risques de rejet/retard, et de découper automatiquement les dossiers par tranches de 10 pour générer des bordereaux conformes aux modèles officiels des organismes de prise en charge (**CNOPS**, **CNSS**, et **AMO TADAMON**).

Dans le cadre des améliorations apportées à cette solution, un **module d'édition directe** a été intégré pour permettre aux administrateurs de modifier les en-têtes et les lignes de facturation en recalculant dynamiquement les montants en lettres et les totaux. De plus, des **tableaux de bord analytiques interactifs (Chart.js)** et des **cartes de sélection d'organismes à design personnalisé** ont été développés afin d'offrir une vision claire de l'état des bordereaux et du volume des dossiers à risque.

**Mots-clés :** *Gestion BAF, Bordereaux Hospitaliers, Import Excel, Chart.js, Édition Dynamique, CNOPS, CNSS, AMO TADAMON, PHP, MySQL.*

---

### Abstract (English)
This final year project focuses on the design, development, and enhancement of a web application dedicated to automating, managing, and analyzing hospital dispatch forms within the Admission and Billing Office (BAF) of the Hassan II Oncology Center (CHU Mohammed VI, Oujda).

The system enables users to import Excel spreadsheets containing patient invoice details, automatically extract records, compute post-discharge delays to identify rejection risks, and split records into groups of 10 to generate standardized dispatch forms compliant with medical insurance providers (**CNOPS**, **CNSS**, and **AMO TADAMON**).

Key enhancements introduced in this project include a **real-time form editing module** allowing administrators to modify dispatch details and patient line items with automatic total recalculation. Furthermore, **interactive visual analytics dashboards (Chart.js)** and **customized organism cards** were implemented to provide administrative personnel with clear insights into dispatch statuses and deadline risk distribution.

**Keywords:** *BAF Management, Hospital Dispatch Forms, Excel Import, Interactive Analytics, Real-time Form Editing, CNOPS, CNSS, AMO TADAMON, PHP, MySQL.*

---

## 🎯 INTRODUCTION GÉNÉRALE

Dans un contexte de transformation numérique de l'administration hospitalière, la modernisation des outils de facturation est essentielle pour garantir l'efficacité des traitements et le recouvrement rapide des créances. Au sein du **Bureau d’Admission et de Facturation (BAF)** du CHU Mohammed VI d'Oujda, le traitement des factures destinées aux organismes payeurs (CNOPS, CNSS, AMO TADAMON) reposait historiquement sur la manipulation manuelle de fichiers Excel volumineux.

Cette méthode manuelle présentait de nombreuses contraintes : temps de traitement élevé, risques d'erreurs de saisie ou d'omission, absence de centralisation et difficulté de suivi des délais légaux de dépôts des factures, pouvant conduire au rejet des dossiers.

Pour répondre à ces enjeux, ce projet a pour objectif de concevoir et faire évoluer une application web complète permettant d'automatiser l'importation des fichiers Excel, de générer automatiquement les bordereaux par lots réglementaires, de fournir un suivi analytique en temps réel des risques de retard, et de permettre la modification sécurisée des documents d'envoi.

---

## 🏢 CHAPITRE I : CONTEXTE DU PROJET & ÉTUDE DE L'EXISTANT

### 1.1 Présentation de l'Organisme d'Accueil
Le **Centre Hospitalier Universitaire (CHU) Mohammed VI d'Oujda** est l'établissement public hospitalo-universitaire de référence dans la région de l'Oriental (inauguré en juillet 2014). Il regroupe plusieurs hôpitaux spécialisés dont le **Centre d'Oncologie Hassan II**, établissement spécialisé dans la prise en charge des affections cancéreuses, disposant de 45 lits d'hospitalisation et d'un hôpital de jour.

### 1.2 Le Bureau d'Admission et de Facturation (BAF)
Le BAF relève du **Service des Affaires Administratives et Économiques (SAAE)**. Il est chargé d'accueillir les patients, d'enregistrer leurs entrées/sorties, de vérifier l'ouverture des droits auprès des organismes d'assurance maladie, d'établir la facturation des prestations et d'élaborer les bordereaux de transmission d'envoi.

### 1.3 Étude de l'Existant & Limites Identifiées
L'étude préalable des opérations manuelles a mis en évidence les limites suivantes :
1. **Lenteur opérationnelle :** Plusieurs heures nécessaires pour ouvrir, trier et regrouper les factures par organisme.
2. **Risque de rejet pour dépassement de délai :** Difficulté d'identifier rapidement les factures dont la date de sortie dépasse 45, 60 ou 90 jours.
3. **Erreurs de calcul & d'alignement :** Risques fréquents lors des sommes manuelles ou des reports dans les modèles Word/Excel.
4. **Manque d'indicateurs visuels :** Pas de tableau de bord consolidé sur les volumes de dossiers acceptés, rejetés ou en retard.

### 1.4 Solution Proposée & Objectifs
La solution développée apporte les fonctionnalités clés suivantes :
- **Importation et lecture automatique Excel** via `PhpSpreadsheet`.
- **Génération automatique de bordereaux par lots de 10 dossiers**.
- **Moteur d'analyse des délais** de sortie (`normal`, `alerte_45`, `risque_retard`, `risque_rejet`).
- **Module d'édition dynamique en temps réel** pour l'administrateur.
- **Tableau de bord analytique graphique (Chart.js)** pour la gestion visuelle des performances.

### 1.5 Cahier des Charges

#### Besoins Fonctionnels
| ID | Besoin | Description |
| :--- | :--- | :--- |
| **BF-01** | Authentification & Rôles | Connexion sécurisée avec séparation des rôles (Admin / Utilisateur Organisme). |
| **BF-02** | Importation Excel | Chargement des fichiers `.xlsx` / `.xls` et extraction des données patients/factures. |
| **BF-03** | Calcul des Délais | Évaluation automatique des jours depuis la date de sortie. |
| **BF-04** | Génération de Bordereaux | Découpage par lots de 10 dossiers par organisme. |
| **BF-05** | Édition / Modification | Possibilité pour l'administrateur de modifier les lignes et en-têtes d'un bordereau. |
| **BF-06** | Graphiques & Statistiques | Affichage de graphiques interactifs (Doughnut & Bar charts). |
| **BF-07** | Impression & Expatriation | Génération de vues imprimables au format PDF officiel. |

#### Besoins Non-Fonctionnels
- **Ergonomie & Design :** Interface moderne (Tailwind CSS) avec cartes thématiques distinctes par organisme.
- **Fiabilité des données :** Calcul dynamique sans distorsion des totaux.
- **Sécurité :** Contrôle des accès par session PHP et journalisation dans un historique d'audit (`historique_baf`).

---

## 📑 CHAPITRE II : ANALYSE ET CONCEPTION (UML & MERISE)

### 2.1 Acteurs du Système
1. **Administrateur :** Accès global à tous les organismes, gestion des utilisateurs, édition/modification des bordereaux, consultation des statistiques générales.
2. **Utilisateur BAF :** Agent rattaché à un organisme spécifique (ex: CNOPS ou CNSS), importateur des fichiers Excel, gestionnaire du suivi des dates d'envoi et d'impression.
3. **Système BAF :** Moteur d'extraction Excel, découpage des lots, calcul des totaux et génération des graphiques.

---

### 2.2 Diagramme de Cas d'Utilisation UML

```mermaid
usecaseDiagram
    actor Admin as "Administrateur"
    actor User as "Utilisateur BAF"
    actor System as "Système BAF"

    User --> (S'authentifier)
    User --> (Importer Fichier Excel)
    User --> (Consulter Bordereaux de son Organisme)
    User --> (Saisir Date d'Envoi)
    User --> (Imprimer PDF)
    User --> (Consulter Graphiques Analytics)

    Admin --> (S'authentifier)
    Admin --> (Gérer les Utilisateurs)
    Admin --> (Consulter Tous les Organismes)
    Admin --> (Éditer / Modifier un Bordereau)
    Admin --> (Générer Bordereau Hebdomadaire)

    (Importer Fichier Excel) ..> (Extraire Données & Calculer Délais) : <<include>>
    (Extraire Données & Calculer Délais) ..> (Générer Lots de 10) : <<include>>
```

---

### 2.3 Modèle Conceptuel (MCD) & Logique (MLD) des Données

#### Diagramme d'Entités-Associations (MCD)

```mermaid
erDiagram
    ORGANISMES ||--o{ UTILISATEURS : "rattache (0,N)"
    UTILISATEURS ||--o{ IMPORTS_EXCEL : "effectue (0,N)"
    UTILISATEURS ||--o{ BORDEREAUX : "crée (0,N)"
    IMPORTS_EXCEL ||--o{ BORDEREAUX : "génère (0,N)"
    IMPORTS_EXCEL ||--o{ PATIENTS : "contient (0,N)"
    BORDEREAUX ||--|{ BORDEREAU_LIGNES : "comprend (1,N)"
    PATIENTS ||--o{ BORDEREAU_LIGNES : "lié à (0,N)"
    BORDEREAUX ||--o{ HISTORIQUE_BAF : "journalise (0,N)"
```

#### Modèle Logique des Données (MLD - Schéma Relationnel)
- **`organismes`** (<u>id_organisme</u>, nom_organisme, type_calcul, format_bordereau, taux_prise_encharge)
- **`utilisateurs`** (<u>id_utilisateur</u>, nom, prenom, email, mot_de_passe, role, #id_organisme)
- **`imports_excel`** (<u>id_import</u>, nom_fichier, date_import, nombre_patients, montant_total, organisme, #id_utilisateur)
- **`patients_cnops`** (<u>id_patient</u>, index_patient, adherents, beneficiaires, affiliations, immat, date_entree, date_sortie, service_entree, service_sortie, reference_facture, montant_total, montant_organisme, part_adherent, organisme, delai_jours, statut_delai, #id_utilisateur, #id_import)
- **`bordereaux`** (<u>id_bordereau</u>, numero_bordereau, organisme, type_prestation, exercice, statut, nombre_dossiers, montant_total, montant_organisme, part_adherent, date_creation, date_envoi, #id_utilisateur, #id_import)
- **`bordereau_lignes`** (<u>id_ligne</u>, #id_bordereau, #id_patient, ordre_ligne, delai_jours, statut_delai)
- **`historique_baf`** (<u>id_historique</u>, type_action, description, utilisateur, organisme, #id_bordereau, date_action)

---

## 💻 CHAPITRE III : RÉALISATION ET NOUVELLES FONCTIONNALITÉS

### 3.1 Environnement et Outils de Développement
- **Serveur Web Local :** WAMP Server (Apache 2.4, PHP 8.2, MySQL 8.0).
- **Langages Côté Serveur :** PHP (PDO, requêtes préparées, transactions).
- **Langages Côté Client :** HTML5, JavaScript (ES6), CSS3.
- **Framework CSS :** Tailwind CSS (CDN).
- **Bibliothèque d'Importation Excel :** `PhpSpreadsheet` v5.7 via Composer.
- **Bibliothèque Graphique :** `Chart.js` (rendu Canvas réactif).
- **Notifications Interactives :** `SweetAlert2`.

---

### 3.2 Architecture de l'Application

```
c:\wamp64\www\PFC 2\
├── 📄 index.php                   # Page de connexion principale
├── 📄 bordereau.php               # Formulaire d'upload Excel par organisme
├── 📄 import_excel.php            # Moteur d'importation, de tri et de découpage
├── 📄 bordereau_view.php          # Vue détaillée du bordereau & intégration mode édition
├── 📄 update_bordereau.php        # Script backend de mise à jour des modifications
├── 📄 bordereaux_list.php         # Historique global des bordereaux
├── 📁 admin/
│   ├── 📄 dashboard.php           # Tableau de bord Admin avec cartes Organismes
│   ├── 📄 users.php               # Gestion des utilisateurs et attributions
│   └── 📄 bordereaux_envoi.php    # Suivi des expéditions
├── 📁 user/
│   └── 📄 dashboard.php           # Dashboard Utilisateur avec Graphiques Chart.js
├── 📁 templates/
│   ├── 📄 bordereau_cnops.php     # Modèle officiel d'impression CNOPS / Mode Édition
│   └── 📄 bordereau_cnss.php      # Modèle officiel d'impression CNSS / Mode Édition
└── 📁 style/
    └── 📄 bordereau.css           # Styles généraux et règles CSS d'édition
```

---

### 3.3 Présentation des Nouvelles Fonctionnalités Réalisées

#### A. Design Personnalisé des Cartes d'Organismes (Espace Admin)
Dans le tableau de bord administrateur ([admin/dashboard.php](file:///c:/wamp64/www/PFC%202/admin/dashboard.php)), chaque organisme dispose désormais d'une identité visuelle distincte permettant à l'utilisateur de repérer immédiatement la structure concernée :
- **CNOPS :** Thème Bleu Royal (`CNOPS • Secteur Public`) avec icône médicale dédiée.
- **CNSS :** Thème Émeraude (`CNSS • Secteur Privé`) avec icône de protection.
- **AMO TADAMON :** Thème Violet/Pourpre (`AMO TADAMON • Solidarité`) avec icône de solidarité.

```php
// Exemple de fonction de thématisation dynamique des organismes
function getOrganismeStyle($nomOrganisme) {
    $nom = strtoupper(trim($nomOrganisme));
    if ($nom === 'CNOPS') {
        return [
            'card_bg' => 'linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%)',
            'badge' => 'CNOPS • Secteur Public',
            'icon' => '<svg ...>...</svg>'
        ];
    }
    // ...
}
```

---

#### B. Tableaux de Bord Analytiques Interactifs (Chart.js)
Afin d'offrir une vision décisionnelle claire, l'espace utilisateur ([user/dashboard.php](file:///c:/wamp64/www/PFC%202/user/dashboard.php)) intègre deux graphiques dynamiques :
1. 🍩 **Graphique Donut (Statuts des Bordereaux) :** Illustre la proportion des bordereaux Enregistrés, Envoyés, Acceptés, Rejetés et Brouillons.
2. 📊 **Graphique en Barres (Analyse des Risques & Délais Dossiers) :** Visualise le volume des dossiers selon le niveau de risque (`Normal <45j`, `Alerte 45j`, `Risque Retard 60j+`, `Risque Rejet 90j+`).

```javascript
// Initialisation du graphique Doughnut des statuts
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Enregistrés', 'Envoyés', 'Acceptés', 'Rejetés', 'Brouillons'],
        datasets: [{
            data: [countEnregistres, countEnvoyes, countAcceptes, countRejetes, countBrouillons],
            backgroundColor: ['#10b981', '#3b82f6', '#14b8a6', '#ef4444', '#f59e0b']
        }]
    }
});
```

---

#### C. Correction & Agrégation des Compteurs de Risque
Auparavant, les cartes de statistiques affichaient une valeur nulle (`0`) car la requête s'effectuait sur la table globale `patients_cnops`. La requête SQL a été ajustée pour joindre `bordereau_lignes` à `bordereaux`, garantissant le comptage exact des dossiers affectés aux bordereaux actifs :

```sql
SELECT COUNT(*) 
FROM bordereau_lignes bl
INNER JOIN bordereaux b ON bl.id_bordereau = b.id_bordereau
WHERE b.organisme = :organisme AND bl.statut_delai = 'alerte_45';
```
*Résultat vérifié :* **66 dossiers en Alerte 45j** pour CNOPS et **21 dossiers** pour CNSS.

---

#### D. Nouveau Module d'Édition et de Modification des Bordereaux
Le bouton **"✏️ Modifier Bordereau"** permet à l'administrateur de basculer en mode édition sur la page [bordereau_view.php](file:///c:/wamp64/www/PFC%202/bordereau_view.php) :
- **Champs d'en-tête éditables :** `N° Bordereau`, `Type Prestation`, `Exercice`, `Organisme`.
- **Lignes de facturation éditables :** `Index Patient`, `Adhérents`, `Bénéficiaires`, `Immatriculation`, `Dates`, `Montants`.
- **Recalcul automatique en JavaScript :** La modification d'un montant réactualise instantanément la ligne TOTAL au bas du tableau.
- **Conversion en Lettres Server-Side :** Lors de la sauvegarde (`update_bordereau.php`), le montant en lettres (`montantEnLettres`) est automatiquement recalculé et mis à jour.

```php
// Enregistrement des modifications backend dans update_bordereau.php
$stmtPatient = $pdo->prepare("
    UPDATE patients_cnops SET
        index_patient = :index_patient,
        adherents = :adherents,
        montant_total = :montant_total,
        montant_organisme = :montant_organisme,
        part_adherent = :part_adherent
    WHERE id_patient = :id_patient
");
```

---

## 🔚 CONCLUSION GÉNÉRALE & PERSPECTIVES

### Conclusion Générale
Ce projet de fin d'études a permis de concevoir, développer et faire évoluer une solution informatique sur mesure adaptée aux exigences opérationnelles du **Bureau d’Admission et de Facturation (BAF)** du CHU Mohammed VI d'Oujda. 

L'application développée automatise l'ensemble du processus : depuis l'acquisition des données Excel jusqu'à la production des bordereaux officiels par tranche de 10 dossiers, en passant par le calcul préventif des risques de dépassement de délais. Les récentes améliorations — à savoir **l'édition directe des documents**, **l'intégration de graphiques analytiques interactifs (Chart.js)** et **l’optimisation visuelle des organismes** — apportent un gain de temps considérable, réduisent le risque d'erreur humaine et offrent une traçabilité complète des opérations.

### Perspectives d'Évolution
Parmi les évolutions envisagées pour le futur de la plateforme :
1. **Notifications Automatiques par Email / SMS :** Alerte automatique des agents lorsque des bordereaux approchent de la date limite de rejet (90 jours).
2. **Module d'Exportation Excel Avancé :** Génération automatique de récapitulatifs mensuels sous format Excel `.xlsx`.
3. **Module AMO Généralisé :** Intégration du modèle spécifique pour l'AMO dès publication de sa trame officielle finale.
