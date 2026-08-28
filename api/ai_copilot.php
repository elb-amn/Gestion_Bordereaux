<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/history.php';

// Security: Administrator access only
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Accès refusé : réservé aux administrateurs.']);
    exit;
}

$adminName = trim(($_SESSION['prenom'] ?? '') . ' ' . ($_SESSION['nom'] ?? 'Admin'));
$input = json_decode(file_get_contents('php://input'), true);
$message = trim($input['message'] ?? '');
$action = trim($input['action'] ?? '');

if (empty($message) && empty($action)) {
    echo json_encode(['success' => false, 'message' => 'Message vide.']);
    exit;
}

try {
    $response = [];

    // ─────────────────────────────────────────────────────────────────────────
    // ACTION : MISE À JOUR DIRECTE D'UN STATUT VIA L'ASSISTANT IA
    // ─────────────────────────────────────────────────────────────────────────
    if ($action === 'execute_update_statut') {
        $idBordereau = intval($input['id_bordereau'] ?? 0);
        $nouveauStatut = trim($input['nouveau_statut'] ?? '');
        $dateEnvoi = trim($input['date_envoi'] ?? date('Y-m-d'));

        $validStatuts = ['brouillon', 'enregistre', 'envoye', 'accepte', 'rejete', 'en_attente'];
        if ($idBordereau <= 0 || !in_array($nouveauStatut, $validStatuts)) {
            echo json_encode(['success' => false, 'message' => 'Paramètres d\'action invalides.']);
            exit;
        }

        // Fetch current bordereau
        $stmtB = $pdo->prepare("SELECT * FROM bordereaux WHERE id_bordereau = :id");
        $stmtB->execute([':id' => $idBordereau]);
        $bord = $stmtB->fetch(PDO::FETCH_ASSOC);

        if (!$bord) {
            echo json_encode(['success' => false, 'message' => 'Bordereau introuvable.']);
            exit;
        }

        $sql = "UPDATE bordereaux SET statut = :statut";
        $params = [':statut' => $nouveauStatut, ':id' => $idBordereau];

        if ($nouveauStatut === 'envoye') {
            $sql .= ", date_envoi = :date_envoi";
            $params[':date_envoi'] = $dateEnvoi;
        } elseif ($nouveauStatut === 'enregistre' && empty($bord['date_enregistrement'])) {
            $sql .= ", date_enregistrement = NOW()";
        }
        $sql .= " WHERE id_bordereau = :id";

        $stmtUp = $pdo->prepare($sql);
        $stmtUp->execute($params);

        // Audit log
        ajouterHistorique(
            $pdo,
            "Action IA - Changement Statut",
            "Statut du bordereau {$bord['numero_bordereau']} passé à '$nouveauStatut' via l'Assistant IA par $adminName.",
            $bord['organisme'],
            $idBordereau
        );

        echo json_encode([
            'success' => true,
            'reply' => "✅ **Action exécutée avec succès !**\n\nLe bordereau **{$bord['numero_bordereau']}** ({$bord['organisme']}) est désormais au statut **" . strtoupper($nouveauStatut) . "**." . ($nouveauStatut === 'envoye' ? " Date d'envoi enregistrée : **$dateEnvoi**." : "") . "\n\n*L'opération a été automatiquement consignée dans le journal d'audit (Historique BAF).*",
            'type' => 'action_completed'
        ]);
        exit;
    }

    // ─────────────────────────────────────────────────────────────────────────
    // MOTEUR DE TRAITEMENT DU LANGAGE NATUREL (NLP / INTENT CLASSIFIER)
    // ─────────────────────────────────────────────────────────────────────────
    $msgLower = mb_strtolower($message, 'UTF-8');

    // 1. INTENTION : SYNTHÈSE DES RISQUES & DÉLAIS
    if (preg_match('/(risque|délai|delai|alerte|retard|rejet|urgenc|critique|45|60|90)/i', $msgLower)) {
        $stmtRisks = $pdo->query("
            SELECT 
                b.organisme,
                COUNT(CASE WHEN bl.statut_delai = 'alerte_45' THEN 1 END) AS alerte_45,
                COUNT(CASE WHEN bl.statut_delai = 'risque_retard' THEN 1 END) AS risque_retard,
                COUNT(CASE WHEN bl.statut_delai = 'risque_rejet' THEN 1 END) AS risque_rejet,
                COUNT(bl.id_ligne) AS total_dossiers,
                SUM(CASE WHEN bl.statut_delai IN ('risque_retard', 'risque_rejet') THEN p.montant_total ELSE 0 END) AS montant_a_risque
            FROM bordereau_lignes bl
            INNER JOIN bordereaux b ON b.id_bordereau = bl.id_bordereau
            INNER JOIN patients_cnops p ON p.id_patient = bl.id_patient
            GROUP BY b.organisme
        ");
        $risksByOrg = $stmtRisks->fetchAll(PDO::FETCH_ASSOC);

        $stmtCritBord = $pdo->query("
            SELECT b.id_bordereau, b.numero_bordereau, b.organisme, b.statut, COUNT(bl.id_ligne) as dossiers_rejet, SUM(p.montant_total) as montant
            FROM bordereau_lignes bl
            INNER JOIN bordereaux b ON b.id_bordereau = bl.id_bordereau
            INNER JOIN patients_cnops p ON p.id_patient = bl.id_patient
            WHERE bl.statut_delai = 'risque_rejet'
            GROUP BY b.id_bordereau
            ORDER BY dossiers_rejet DESC
            LIMIT 3
        ");
        $critBord = $stmtCritBord->fetchAll(PDO::FETCH_ASSOC);

        $reply = "### ⚠️ **Synthèse Intelligente des Risques & Délais**\n\n";
        $reply .= "Voici l'évaluation en temps réel des dossiers patients calculée selon la règle $\\text{Date du jour} - \\text{Date de sortie}$ :\n\n";

        $totalAlerte = 0; $totalRetard = 0; $totalRejet = 0; $totalMontantRisque = 0;

        foreach ($risksByOrg as $r) {
            $totalAlerte += $r['alerte_45'];
            $totalRetard += $r['risque_retard'];
            $totalRejet  += $r['risque_rejet'];
            $totalMontantRisque += $r['montant_a_risque'];

            $reply .= "🏢 **{$r['organisme']} :**\n";
            $reply .= "• 🟡 **Alerte 45j :** `{$r['alerte_45']} dossiers`\n";
            $reply .= "• 🟠 **Risque Retard (60j+) :** `{$r['risque_retard']} dossiers`\n";
            $reply .= "• 🔴 **Risque Rejet (90j+) :** `{$r['risque_rejet']} dossiers` *(Urgence maximale)*\n\n";
        }

        $reply .= "📊 **Bilan Global :**\n";
        $reply .= "- Total dossiers en alerte modérée : **{$totalAlerte}**\n";
        $reply .= "- Total dossiers en risque critique : **" . ($totalRetard + $totalRejet) . "**\n";
        $reply .= "- 💰 **Montant financier menacé de non-remboursement :** `" . number_format($totalMontantRisque, 2, ',', ' ') . " DH`\n\n";

        if (!empty($critBord)) {
            $reply .= "🚨 **Bordereaux prioritaires à traiter immédiatement :**\n";
            foreach ($critBord as $cb) {
                $reply .= "- [Bordereau {$cb['numero_bordereau']} ({$cb['organisme']})](../bordereau_view.php?id={$cb['id_bordereau']}) : **{$cb['dossiers_rejet']} dossiers à +90j** (" . number_format($cb['montant'], 2, ',', ' ') . " DH)\n";
            }
        }

        $response = ['success' => true, 'reply' => $reply, 'type' => 'risk_summary'];
    }

    // 2. INTENTION : STATISTIQUES FINANCIÈRES & RECOUVREMENT
    elseif (preg_match('/(montant|argent|financ|recouvrement|total|somme|créance|chiffre|dh)/i', $msgLower)) {
        $stmtFinance = $pdo->query("
            SELECT 
                organisme,
                COUNT(id_bordereau) as nb_bordereaux,
                SUM(nombre_dossiers) as nb_dossiers,
                SUM(montant_total) as montant_total,
                SUM(montant_organisme) as part_organisme,
                SUM(part_adherent) as part_adherent,
                COUNT(CASE WHEN statut = 'accepte' THEN 1 END) as nb_acceptes,
                COUNT(CASE WHEN statut = 'rejete' THEN 1 END) as nb_rejetes
            FROM bordereaux
            GROUP BY organisme
        ");
        $finance = $stmtFinance->fetchAll(PDO::FETCH_ASSOC);

        $reply = "### 💰 **Bilan Financier & Recouvrement BAF**\n\n";
        $totalGlobal = 0; $totalOrg = 0; $totalAdh = 0; $totalBord = 0;

        foreach ($finance as $f) {
            $totalGlobal += $f['montant_total'];
            $totalOrg    += $f['part_organisme'];
            $totalAdh    += $f['part_adherent'];
            $totalBord   += $f['nb_bordereaux'];

            $reply .= "🏛️ **{$f['organisme']} :**\n";
            $reply .= "• Montant Total Facturé : **" . number_format($f['montant_total'], 2, ',', ' ') . " DH**\n";
            $reply .= "• Prise en charge Organisme : `" . number_format($f['part_organisme'], 2, ',', ' ') . " DH`\n";
            $reply .= "• Part Adhérent (Ticket modérateur) : `" . number_format($f['part_adherent'], 2, ',', ' ') . " DH`\n";
            $reply .= "• Volume : `{$f['nb_bordereaux']} bordereaux` ({$f['nb_dossiers']} dossiers)\n\n";
        }

        $reply .= "📈 **Total Général Consolidé :**\n";
        $reply .= "• 💵 **Montant Total Facturé au CHU :** `" . number_format($totalGlobal, 2, ',', ' ') . " DH`\n";
        $reply .= "• 🏥 **À recouvrer auprès des mutuelles :** `" . number_format($totalOrg, 2, ',', ' ') . " DH`\n";
        $reply .= "• 👤 **Part patients :** `" . number_format($totalAdh, 2, ',', ' ') . " DH`\n";

        $response = ['success' => true, 'reply' => $reply, 'type' => 'financial_summary'];
    }

    // 3. INTENTION : BORDEREAUX REJETÉS OU PROBLÈMES
    elseif (preg_match('/(rejet|refus|bloqu|problème|anomalie)/i', $msgLower)) {
        $stmtRejets = $pdo->query("
            SELECT id_bordereau, numero_bordereau, organisme, montant_total, date_creation, nombre_dossiers, motif_rejet
            FROM bordereaux
            WHERE statut = 'rejete'
            ORDER BY date_creation DESC
        ");
        $rejets = $stmtRejets->fetchAll(PDO::FETCH_ASSOC);

        if (empty($rejets)) {
            $reply = "✅ **Excellente nouvelle !**\n\nAucun bordereau n'est actuellement marqué comme **Rejeté** dans la base de données.";
        } else {
            $reply = "### ❌ **Liste des Bordereaux Rejetés (" . count($rejets) . ")**\n\n";
            $reply .= "Voici les bordereaux ayant fait l'objet d'un refus par les organismes :\n\n";
            foreach ($rejets as $rej) {
                $motif = !empty($rej['motif_rejet']) ? $rej['motif_rejet'] : "Non spécifié";
                $reply .= "• **[Bordereau {$rej['numero_bordereau']}](../bordereau_view.php?id={$rej['id_bordereau']})** ({$rej['organisme']})\n";
                $reply .= "  - Montant : `" . number_format($rej['montant_total'], 2, ',', ' ') . " DH` ({$rej['nombre_dossiers']} dossiers)\n";
                $reply .= "  - Motif : *{$motif}*\n";
                $reply .= "  - [👉 Ouvrir pour rectifier / rééditer](../bordereau_view.php?id={$rej['id_bordereau']})\n\n";
            }
        }

        $response = ['success' => true, 'reply' => $reply, 'type' => 'rejected_list'];
    }

    // 4. INTENTION : RECHERCHE D'UN PATIENT OU DOSSIER
    elseif (preg_match('/(patient|cherch|trouv|dossier|index|nom|immat|adhérent|adherent|facture|fac)/i', $msgLower)) {
        // Extract possible search term
        $searchTerm = preg_replace('/(cherche|chercher|trouve|trouver|le|la|les|patient|dossier|facture|nom|qui|est|dans|quel|bordereau)/iu', '', $message);
        $searchTerm = trim($searchTerm, " ?:!.,");

        if (strlen($searchTerm) < 2) {
            $reply = "🔍 **Recherche Intelligente de Dossier Patient**\n\nVeuillez préciser le nom, l'index ou le numéro de facture du patient à rechercher.\n\n*Exemple :* `Recherche le patient Mansouri` ou `Où se trouve la facture FAC22814 ?`";
        } else {
            $stmtSearch = $pdo->prepare("
                SELECT 
                    p.id_patient, p.index_patient, p.adherents, p.beneficiaires, p.reference_facture, 
                    p.montant_total, p.date_entree, p.date_sortie, p.delai_jours, p.statut_delai, p.organisme,
                    b.id_bordereau, b.numero_bordereau, b.statut as statut_bordereau, bl.ordre_ligne
                FROM patients_cnops p
                LEFT JOIN bordereau_lignes bl ON bl.id_patient = p.id_patient
                LEFT JOIN bordereaux b ON b.id_bordereau = bl.id_bordereau
                WHERE p.adherents LIKE :q 
                   OR p.beneficiaires LIKE :q 
                   OR p.index_patient LIKE :q 
                   OR p.reference_facture LIKE :q
                   OR p.immat LIKE :q
                LIMIT 5
            ");
            $stmtSearch->execute([':q' => "%$searchTerm%"]);
            $results = $stmtSearch->fetchAll(PDO::FETCH_ASSOC);

            if (empty($results)) {
                $reply = "🔍 **Résultat de recherche pour :** `\"$searchTerm\"`\n\nAucun patient ou facture ne correspond à ce critère dans la base de données.";
            } else {
                $reply = "### 👤 **Résultats de Recherche (" . count($results) . " trouvé(s))**\n\n";
                foreach ($results as $res) {
                    $delaiBadge = $res['delai_jours'] > 90 ? "🔴 Risque Rejet ({$res['delai_jours']}j)" : ($res['delai_jours'] > 60 ? "🟠 Retard ({$res['delai_jours']}j)" : "🟢 Normal ({$res['delai_jours']}j)");
                    $reply .= "• **Patient :** **{$res['adherents']}** (Bénéficiaire : {$res['beneficiaires']})\n";
                    $reply .= "  - Index : `{$res['index_patient']}` | Facture : `{$res['reference_facture']}`\n";
                    $reply .= "  - Montant : **" . number_format($res['montant_total'], 2, ',', ' ') . " DH** | Organisme : **{$res['organisme']}**\n";
                    $reply .= "  - Délai sortie : $delaiBadge\n";
                    if (!empty($res['id_bordereau'])) {
                        $reply .= "  - 📄 **Bordereau :** [{$res['numero_bordereau']} (Ligne {$res['ordre_ligne']})](../bordereau_view.php?id={$res['id_bordereau']}) - Statut : `{$res['statut_bordereau']}`\n";
                    } else {
                        $reply .= "  - ℹ️ *Non encore affecté à un bordereau.*\n";
                    }
                    $reply .= "\n";
                }
            }
        }
        $response = ['success' => true, 'reply' => $reply, 'type' => 'patient_search'];
    }

    // 5. INTENTION : HISTORIQUE D'AUDIT & DERNIÈRES ACTIONS
    elseif (preg_match('/(historique|audit|action|qui a|dernier|log|modifi)/i', $msgLower)) {
        $stmtHisto = $pdo->query("
            SELECT h.*, b.numero_bordereau
            FROM historique_baf h
            LEFT JOIN bordereaux b ON b.id_bordereau = h.id_bordereau
            ORDER BY h.date_action DESC
            LIMIT 5
        ");
        $logs = $stmtHisto->fetchAll(PDO::FETCH_ASSOC);

        $reply = "### 📋 **Dernières Actions du Journal d'Audit (Historique BAF)**\n\n";
        foreach ($logs as $l) {
            $dateFmt = date('d/m/Y H:i', strtotime($l['date_action']));
            $bordLink = !empty($l['numero_bordereau']) ? " - Bordereau [{$l['numero_bordereau']}](../bordereau_view.php?id={$l['id_bordereau']})" : "";
            $reply .= "• **{$l['type_action']}** ({$l['organisme']})\n";
            $reply .= "  - {$l['description']}{$bordLink}\n";
            $reply .= "  - 👤 *Par : {$l['utilisateur']} le {$dateFmt}*\n\n";
        }
        $reply .= "[👉 Consulter l'historique complet des actions](historique.php)";

        $response = ['success' => true, 'reply' => $reply, 'type' => 'history_log'];
    }


    // 6. INTENTION : RAPPORT / NOTE DE SYNTHÈSE POUR LE DIRECTEUR
    elseif (preg_match('/(rapport|synthèse|synthese|directeur|note|bilan|résumé|resume|réunion|reunion)/i', $msgLower)) {
        $stmtTot = $pdo->query("SELECT COUNT(*) as nb_b, SUM(nombre_dossiers) as nb_d, SUM(montant_total) as m_tot, SUM(montant_organisme) as m_org FROM bordereaux")->fetch(PDO::FETCH_ASSOC);
        $stmtCrit = $pdo->query("SELECT COUNT(*) FROM bordereau_lignes WHERE statut_delai IN ('risque_retard', 'risque_rejet')")->fetchColumn();
        
        $dateJour = date('d/m/Y');
        $mTotFmt = number_format($stmtTot['m_tot'] ?? 0, 2, ',', ' ');
        $mOrgFmt = number_format($stmtTot['m_org'] ?? 0, 2, ',', ' ');

        $reply = "### 📄 **Note de Synthèse Exécutive (Prête pour la Direction)**\n\n";
        $reply .= "*Émise le $dateJour par l'Assistant IA BAF - CHU Mohammed VI d'Oujda*\n\n";
        $reply .= "**Objet :** Point de situation sur la facturation et les créances des organismes gestionnaires.\n\n";
        $reply .= "**1. Volume d'activité global :**\n";
        $reply .= "À ce jour, le Bureau d'Admission et de Facturation a traité et structuré **{$stmtTot['nb_b']} bordereaux**, représentant un ensemble de **{$stmtTot['nb_d']} dossiers patients**, pour un montant total facturé de **{$mTotFmt} DH** (dont **{$mOrgFmt} DH** pris en charge par les tiers payeurs CNOPS, CNSS et AMO TADAMON).\n\n";
        $reply .= "**2. Vigilance Délais & Risques de Recouvrement :**\n";
        $reply .= "Le système a identifié **{$stmtCrit} dossiers patients** en situation de dépassement ou d'approche des seuils critiques (60j à 90j). Des actions prioritaires de transmission sont en cours pour sécuriser le recouvrement de ces créances et éviter tout rejet pour forclusion de délai.\n\n";
        $reply .= "**3. Recommandations de l'IA :**\n";
        $reply .= "• Clôturer et expédier en priorité les bordereaux CNOPS du secteur oncologie avant la fin de semaine.\n";
        $reply .= "• Effectuer les relances auprès de la CNSS pour les bordereaux transmis en statut 'Envoyé' depuis plus de 30 jours.";

        $response = ['success' => true, 'reply' => $reply, 'type' => 'executive_summary'];
    }

    // 7. INTENTION : RÈGLEMENTATION & DÉLAIS LÉGAUX
    elseif (preg_match('/(loi|règle|regle|délai légal|delai legal|convention|pourquoi 90|pourquoi 45)/i', $msgLower)) {
        $reply = "### 📚 **Rappel Réglementaire des Délais Hospitaliers**\n\n";
        $reply .= "Selon les conventions nationales liant le CHU aux organismes payeurs (*CNOPS / CNSS / AMO*) :\n\n";
        $reply .= "1. 🟢 **Délai Normal (< 45 jours) :** Période d'instruction standard et de regroupement des pièces justificatives.\n";
        $reply .= "2. 🟡 **Seuil d'Alerte (45 à 59 jours) :** Début de la zone de vigilance administrative. Le bordereau doit être édité et validé.\n";
        $reply .= "3. 🟠 **Risque de Retard (60 à 89 jours) :** Retard caractérisé exposant à des délais de remboursement allongés.\n";
        $reply .= "4. 🔴 **Risque de Rejet (90 jours et plus) :** **Dépassement du délai de forclusion légal**. Tout dossier présenté au-delà de 90 jours après la date de sortie du patient peut être rejeté sans recours par l'organisme d'assurance.";

        $response = ['success' => true, 'reply' => $reply, 'type' => 'compliance_info'];
    }

    // 8. INTENTION PAR DÉFAUT / SALUTATION / AIDE
    else {
        $reply = "👋 **Bonjour $adminName ! Je suis votre Copilot IA d'Administration BAF.**\n\n";
        $reply .= "Je peux analyser vos données, surveiller les délais légaux et vous assister dans le pilotage financier du CHU. Voici ce que vous pouvez me demander :\n\n";
        $reply .= "• ⚠️ *« Fais-moi la synthèse des dossiers en risque de rejet »*\n";
        $reply .= "• 💰 *« Quel est le montant total facturé par organisme ? »*\n";
        $reply .= "• ❌ *« Y a-t-il des bordereaux rejetés ? »*\n";
        $reply .= "• 🔍 *« Où se trouve le dossier du patient Mansouri ? »*\n";
        $reply .= "• 📋 *« Montre-moi les dernières actions du journal d'audit »*\n";
        $reply .= "• 📄 *« Rédige-moi une note de synthèse pour la direction »*";

        $response = ['success' => true, 'reply' => $reply, 'type' => 'general_help'];
    }

    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur de traitement IA : ' . $e->getMessage()]);
    exit;
}
