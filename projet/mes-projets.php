<?php

session_start();

require_once "../includes/connexion-db.php";

// ========================================
// VÉRIFIER LA CONNEXION
// ========================================

if (
    !isset($_SESSION["utilisateur_id"]) ||
    !is_numeric($_SESSION["utilisateur_id"])
) {
    header("Location: ../connexion.php");
    exit;
}

$utilisateur_id = (int) $_SESSION["utilisateur_id"];

// ========================================
// RÉCUPÉRER LES PROJETS DE L'UTILISATEUR
// ========================================

$requete = $connexion->prepare(
    "SELECT *
     FROM projets
     WHERE utilisateur_id = ?
     ORDER BY date_creation DESC"
);

$requete->execute([$utilisateur_id]);

$projets = $requete->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="fr">

<head>

```
<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>Mes projets - SAMA PLAN</title>

<link
    rel="stylesheet"
    href="../css/style.css?v=5"
>

<style>

    /* ========================================
       PAGE MES PROJETS
    ======================================== */

    .projets-page {

        width: 92%;

        max-width: 1150px;

        margin: 40px auto 60px;

    }


    /* ========================================
       EN-TÊTE
    ======================================== */

    .projets-header {

        background: #ffffff;

        padding: 30px;

        border-radius: 14px;

        box-shadow:
            0 5px 20px
            rgba(0, 0, 0, 0.08);

        margin-bottom: 30px;

    }


    .projets-header h1 {

        margin: 0 0 10px;

        color: #1f2937;

        font-size: 32px;

    }


    .projets-header p {

        color: #6b7280;

        margin: 0 0 22px;

        line-height: 1.6;

    }


    /* ========================================
       BOUTONS
    ======================================== */

    .projets-actions {

        display: flex;

        gap: 12px;

        flex-wrap: wrap;

    }


    .btn-projet {

        display: inline-block;

        padding: 11px 18px;

        border-radius: 8px;

        text-decoration: none;

        font-weight: bold;

        transition: 0.2s ease;

    }


    .btn-nouveau {

        background: #2563eb;

        color: #ffffff;

    }


    .btn-nouveau:hover {

        background: #1d4ed8;

        color: #ffffff;

        text-decoration: none;

    }


    .btn-retour {

        background: #6b7280;

        color: #ffffff;

    }


    .btn-retour:hover {

        background: #4b5563;

        color: #ffffff;

        text-decoration: none;

    }


    /* ========================================
       TITRE DE SECTION
    ======================================== */

    .projets-section-title {

        color: #1f2937;

        margin: 0 0 18px;

    }


    /* ========================================
       GRILLE DES PROJETS
    ======================================== */

    .projets-grid {

        display: grid;

        grid-template-columns:
            repeat(
                auto-fit,
                minmax(300px, 1fr)
            );

        gap: 22px;

    }


    /* ========================================
       CARTE PROJET
    ======================================== */

    .projet-card {

        background: #ffffff;

        border-radius: 14px;

        padding: 24px;

        box-shadow:
            0 5px 20px
            rgba(0, 0, 0, 0.08);

        border: 1px solid #e5e7eb;

        transition:
            transform 0.2s ease,
            box-shadow 0.2s ease;

    }


    .projet-card:hover {

        transform: translateY(-3px);

        box-shadow:
            0 10px 28px
            rgba(0, 0, 0, 0.12);

    }


    .projet-card h2 {

        margin: 0 0 18px;

        color: #1f2937;

        font-size: 22px;

    }


    /* ========================================
       INFORMATIONS
    ======================================== */

    .projet-info {

        margin-bottom: 20px;

    }


    .projet-info p {

        margin: 9px 0;

        color: #4b5563;

        line-height: 1.5;

    }


    .projet-info strong {

        color: #1f2937;

    }


    .projet-budget {

        font-size: 20px;

        font-weight: bold;

        color: #2563eb !important;

        margin-top: 15px !important;

    }


    .projet-statut {

        display: inline-block;

        padding: 5px 10px;

        border-radius: 20px;

        background: #f3f4f6;

        color: #374151;

        font-weight: bold;

    }


    /* ========================================
       BOUTON DÉTAILS
    ======================================== */

    .btn-details {

        display: block;

        width: 100%;

        box-sizing: border-box;

        padding: 12px;

        text-align: center;

        background: #2563eb;

        color: #ffffff;

        border-radius: 8px;

        text-decoration: none;

        font-weight: bold;

        margin-top: 20px;

        transition: 0.2s ease;

    }


    .btn-details:hover {

        background: #1d4ed8;

        color: #ffffff;

        text-decoration: none;

    }


    /* ========================================
       AUCUN PROJET
    ======================================== */

    .aucun-projet {

        background: #ffffff;

        padding: 40px 25px;

        border-radius: 14px;

        box-shadow:
            0 5px 20px
            rgba(0, 0, 0, 0.08);

        text-align: center;

    }


    .aucun-projet h2 {

        color: #1f2937;

        margin-bottom: 12px;

    }


    .aucun-projet p {

        color: #6b7280;

        margin-bottom: 22px;

    }


    /* ========================================
       MOBILE
    ======================================== */

    @media (max-width: 600px) {

        .projets-page {

            width: 94%;

            margin-top: 25px;

        }


        .projets-header {

            padding: 22px;

        }


        .projets-header h1 {

            font-size: 25px;

        }


        .projets-grid {

            grid-template-columns: 1fr;

        }


        .projet-card {

            padding: 20px;

        }


        .projets-actions {

            flex-direction: column;

        }


        .btn-projet {

            text-align: center;

        }

    }

</style>


</head>

<body>

<div class="projets-page">


<!-- ========================================
     EN-TÊTE
========================================= -->

<div class="projets-header">

    <h1>
        📋 Mes projets
    </h1>

    <p>

        Bienvenue
        <strong>
            <?php echo htmlspecialchars(
                $_SESSION["prenom"] ?? "",
                ENT_QUOTES,
                "UTF-8"
            ); ?>
        </strong>.

        Voici la liste de vos projets de maison.

    </p>


    <div class="projets-actions">

        <a
            href="nouveau.php"
            class="btn-projet btn-nouveau"
        >
            ➕ Créer un nouveau projet
        </a>


        <a
            href="../dashboard.php"
            class="btn-projet btn-retour"
        >
            ← Retour au dashboard
        </a>

    </div>

</div>


<!-- ========================================
     LISTE DES PROJETS
========================================= -->

<?php if (!empty($projets)): ?>

    <h2 class="projets-section-title">
        🏠 Vos projets
    </h2>


    <div class="projets-grid">


        <?php foreach ($projets as $projet): ?>


            <div class="projet-card">


                <h2>

                    🏠

                    <?php echo htmlspecialchars(
                        $projet["nom_projet"] ?? "Projet sans nom",
                        ENT_QUOTES,
                        "UTF-8"
                    ); ?>

                </h2>


                <div class="projet-info">


                    <p>

                        <strong>
                            🏡 Type :
                        </strong>

                        <?php echo htmlspecialchars(
                            $projet["type_maison"] ?? "",
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>

                    </p>


                    <p>

                        <strong>
                            📐 Surface :
                        </strong>

                        <?php echo htmlspecialchars(
                            $projet["surface"] ?? "",
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>

                        m²

                    </p>


                    <p>

                        <strong>
                            🛏️ Chambres :
                        </strong>

                        <?php echo (int) (
                            $projet["nombre_chambres"] ?? 0
                        ); ?>

                    </p>


                    <p>

                        <strong>
                            🏢 Étages :
                        </strong>

                        <?php echo (int) (
                            $projet["nombre_etages"] ?? 0
                        ); ?>

                    </p>


                    <p class="projet-budget">

                        💰

                        <?php echo number_format(
                            (float) (
                                $projet["budget"] ?? 0
                            ),
                            0,
                            ",",
                            " "
                        ); ?>

                        FCFA

                    </p>


                    <p>

                        <strong>
                            📌 Statut :
                        </strong>

                        <span class="projet-statut">

                            <?php echo htmlspecialchars(
                                $projet["statut"] ?? "",
                                ENT_QUOTES,
                                "UTF-8"
                            ); ?>

                        </span>

                    </p>


                    <p>

                        <strong>
                            📅 Créé le :
                        </strong>

                        <?php echo htmlspecialchars(
                            $projet["date_creation"] ?? "",
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>

                    </p>


                </div>


                <a
                    href="details.php?id=<?php echo (int) $projet["id"]; ?>"
                    class="btn-details"
                >
                    👁️ Voir les détails
                </a>


            </div>


        <?php endforeach; ?>


    </div>


<?php else: ?>


    <div class="aucun-projet">

        <h2>
            🏠 Aucun projet pour le moment
        </h2>

        <p>
            Vous n'avez encore créé aucun projet.
            Commencez dès maintenant votre projet de maison.
        </p>


        <a
            href="nouveau.php"
            class="btn-projet btn-nouveau"
        >
            🚀 Créer mon premier projet
        </a>

    </div>


<?php endif; ?>


</div>

</body>

</html>
