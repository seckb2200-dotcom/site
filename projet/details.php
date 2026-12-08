<?php

session_start();

require_once "../includes/connexion-db.php";

/*
|--------------------------------------------------------------------------
| Vérification de la connexion utilisateur
|--------------------------------------------------------------------------
*/

if (
    !isset($_SESSION["utilisateur_id"]) ||
    !is_numeric($_SESSION["utilisateur_id"])
) {
    header("Location: ../connexion.php");
    exit;
}

$utilisateur_id = (int) $_SESSION["utilisateur_id"];


/*
|--------------------------------------------------------------------------
| Vérification de l'identifiant du projet
|--------------------------------------------------------------------------
*/

if (
    !isset($_GET["id"]) ||
    !is_numeric($_GET["id"])
) {
    die("Projet invalide.");
}

$projet_id = (int) $_GET["id"];

if ($projet_id <= 0) {
    die("Projet invalide.");
}


/*
|--------------------------------------------------------------------------
| Récupération du projet
| Le projet doit appartenir à l'utilisateur connecté
|--------------------------------------------------------------------------
*/

$requete = $connexion->prepare(
    "SELECT *
     FROM projets
     WHERE id = ?
     AND utilisateur_id = ?
     LIMIT 1"
);

$requete->execute([
    $projet_id,
    $utilisateur_id
]);

$projet = $requete->fetch(PDO::FETCH_ASSOC);


/*
|--------------------------------------------------------------------------
| Vérification du projet
|--------------------------------------------------------------------------
*/

if (!$projet) {
    die("Projet introuvable.");
}


/*
|--------------------------------------------------------------------------
| Récupération du plan associé au projet
|--------------------------------------------------------------------------
*/

$requete = $connexion->prepare(
    "SELECT plans.*
     FROM projets_plans
     INNER JOIN plans
        ON projets_plans.plan_id = plans.id
     WHERE projets_plans.projet_id = ?
     ORDER BY projets_plans.date_selection DESC
     LIMIT 1"
);

$requete->execute([$projet_id]);

$plan = $requete->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Détails du projet - SAMA PLAN
    </title>

    <link
        rel="stylesheet"
        href="../css/style.css?v=5"
    >

    <style>

        .projet-details {
            width: 90%;
            max-width: 900px;
            margin: 40px auto;
            background: #ffffff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .projet-details h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        .projet-details h2 {
            margin-top: 25px;
            margin-bottom: 20px;
            color: #1f2937;
        }

        .projet-details h3 {
            margin-bottom: 15px;
            color: #2563eb;
        }

        .info {
            margin-bottom: 12px;
            padding: 12px 15px;
            background: #f4f6f8;
            border-radius: 8px;
        }

        .info strong {
            color: #374151;
        }

        .description {
            line-height: 1.6;
            margin-top: 10px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 25px;
        }

        .actions a {
            display: inline-block;
            padding: 12px 18px;
            border-radius: 8px;
            background: #f1f2f6;
            color: #222;
            text-decoration: none;
            transition: 0.2s;
        }

        .actions a:hover {
            background: #ddd;
            text-decoration: none;
        }

        .actions .principal {
            background: #2563eb;
            color: #ffffff;
        }

        .actions .principal:hover {
            background: #1d4ed8;
        }

        .actions .danger {
            background: #e74c3c;
            color: #ffffff;
        }

        .actions .danger:hover {
            background: #c0392b;
        }

        .plan-box {
            padding: 20px;
            margin-top: 15px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
        }

        .plan-box h3 {
            margin-top: 0;
        }

        .estimation-box {
            padding: 20px;
            margin-top: 15px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
        }

        .estimation-box a {
            display: inline-block;
            margin: 6px 0;
            color: #2563eb;
            font-weight: bold;
            text-decoration: none;
        }

        .estimation-box a:hover {
            text-decoration: underline;
        }

        .retour {
            margin-top: 25px;
        }

        .message-plan {
            padding: 15px;
            background: #fff7ed;
            border: 1px solid #fed7aa;
            border-radius: 8px;
            color: #9a3412;
        }

        @media (max-width: 600px) {

            .projet-details {
                width: 94%;
                margin: 25px auto;
                padding: 22px;
            }

            .projet-details h1 {
                font-size: 24px;
            }

            .actions {
                flex-direction: column;
            }

            .actions a {
                width: 100%;
                text-align: center;
                box-sizing: border-box;
            }

        }

    </style>

</head>

<body>

<div class="projet-details">

    <!-- =========================================================
         TITRE
    ========================================================== -->

    <h1>📋 Détails du projet</h1>


    <!-- =========================================================
         INFORMATIONS DU PROJET
    ========================================================== -->

    <h2>

        <?php

        echo htmlspecialchars(
            $projet["nom_projet"],
            ENT_QUOTES,
            "UTF-8"
        );

        ?>

    </h2>


    <div class="info">

        <strong>🏠 Type de maison :</strong>

        <?php

        echo htmlspecialchars(
            $projet["type_maison"],
            ENT_QUOTES,
            "UTF-8"
        );

        ?>

    </div>


    <div class="info">

        <strong>🏢 Nombre d'étages :</strong>

        <?php

        echo htmlspecialchars(
            $projet["nombre_etages"],
            ENT_QUOTES,
            "UTF-8"
        );

        ?>

    </div>


    <div class="info">

        <strong>🛏️ Nombre de chambres :</strong>

        <?php

        echo htmlspecialchars(
            $projet["nombre_chambres"],
            ENT_QUOTES,
            "UTF-8"
        );

        ?>

    </div>


    <div class="info">

        <strong>📐 Surface :</strong>

        <?php

        echo htmlspecialchars(
            $projet["surface"],
            ENT_QUOTES,
            "UTF-8"
        );

        ?>

        m²

    </div>


    <div class="info">

        <strong>💰 Budget :</strong>

        <?php

        echo number_format(
            (float) $projet["budget"],
            0,
            ",",
            " "
        );

        ?>

        FCFA

    </div>


    <div class="info">

        <strong>📌 Statut :</strong>

        <?php

        echo htmlspecialchars(
            $projet["statut"],
            ENT_QUOTES,
            "UTF-8"
        );

        ?>

    </div>


    <div class="info">

        <strong>📅 Date de création :</strong>

        <?php

        echo htmlspecialchars(
            $projet["date_creation"],
            ENT_QUOTES,
            "UTF-8"
        );

        ?>

    </div>


    <div class="info">

        <strong>📝 Description :</strong>

        <div class="description">

            <?php

            if (!empty($projet["description"])) {

                echo nl2br(
                    htmlspecialchars(
                        $projet["description"],
                        ENT_QUOTES,
                        "UTF-8"
                    )
                );

            } else {

                echo "Aucune description.";

            }

            ?>

        </div>

    </div>


    <hr>


    <!-- =========================================================
         PLAN SÉLECTIONNÉ
    ========================================================== -->

    <h2>🏠 Plan sélectionné</h2>


    <?php if ($plan): ?>

        <div class="plan-box">

            <h3>

                <?php

                echo htmlspecialchars(
                    $plan["nom"],
                    ENT_QUOTES,
                    "UTF-8"
                );

                ?>

            </h3>


            <?php if (!empty($plan["description"])): ?>

                <p>

                    <?php

                    echo nl2br(
                        htmlspecialchars(
                            $plan["description"],
                            ENT_QUOTES,
                            "UTF-8"
                        )
                    );

                    ?>

                </p>

            <?php endif; ?>


            <div class="info">

                <strong>📐 Surface :</strong>

                <?php

                echo htmlspecialchars(
                    $plan["surface"],
                    ENT_QUOTES,
                    "UTF-8"
                );

                ?>

                m²

            </div>


            <div class="info">

                <strong>🛏️ Chambres :</strong>

                <?php

                echo htmlspecialchars(
                    $plan["chambres"],
                    ENT_QUOTES,
                    "UTF-8"
                );

                ?>

            </div>


            <div class="info">

                <strong>🛋️ Salon :</strong>

                <?php

                echo htmlspecialchars(
                    $plan["salon"],
                    ENT_QUOTES,
                    "UTF-8"
                );

                ?>

            </div>


            <div class="info">

                <strong>🍳 Cuisine :</strong>

                <?php

                echo htmlspecialchars(
                    $plan["cuisine"],
                    ENT_QUOTES,
                    "UTF-8"
                );

                ?>

            </div>


            <div class="info">

                <strong>🚿 Salles de bain :</strong>

                <?php

                echo htmlspecialchars(
                    $plan["salles_bain"],
                    ENT_QUOTES,
                    "UTF-8"
                );

                ?>

            </div>


            <div class="info">

                <strong>🏢 Étages :</strong>

                <?php

                echo htmlspecialchars(
                    $plan["nombre_etages"],
                    ENT_QUOTES,
                    "UTF-8"
                );

                ?>

            </div>


            <div class="info">

                <strong>💰 Prix :</strong>

                <?php

                echo number_format(
                    (float) $plan["prix"],
                    0,
                    ",",
                    " "
                );

                ?>

                FCFA

            </div>

        </div>


    <?php else: ?>

        <div class="plan-box">

            <div class="message-plan">

                <strong>ℹ️ Aucun plan sélectionné</strong>

                <p>
                    Aucun plan n'a encore été sélectionné
                    pour ce projet.
                </p>

            </div>


            <div class="actions">

                <!-- CORRECTION IMPORTANTE :
                     le dossier s'appelle plans et non plan -->

                <a
                    href="../plans/index.php"
                    class="principal"
                >
                    🏠 Choisir un plan
                </a>

            </div>

        </div>

    <?php endif; ?>


    <hr>


    <!-- =========================================================
         ESTIMATION
    ========================================================== -->

    <h2>💰 Estimation du projet</h2>


    <div class="estimation-box">

        <p>

            <a
                href="../estimation/calcul.php?projet_id=<?php echo (int) $projet["id"]; ?>"
            >
                🧮 Faire une nouvelle estimation
            </a>

        </p>


        <p>

            <a
                href="../estimation/historique.php?projet_id=<?php echo (int) $projet["id"]; ?>"
            >
                📊 Voir l'historique des estimations
            </a>

        </p>

    </div>


    <!-- =========================================================
         ACTIONS
    ========================================================== -->

    <div class="actions">

        <a
            href="modification.php?id=<?php echo (int) $projet["id"]; ?>"
            class="principal"
        >
            ✏️ Modifier le projet
        </a>


        <a
            href="supprimer.php?id=<?php echo (int) $projet["id"]; ?>"
            class="danger"
        >
            🗑️ Supprimer le projet
        </a>


        <a href="mes-projets.php">
    ← Retour à mes projets
</a>


        <a
            href="../dashboard.php"
        >
            🏠 Retour au dashboard
        </a>

    </div>

</div>

</body>

</html>