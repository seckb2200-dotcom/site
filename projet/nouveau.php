<?php

session_start();

require_once "../includes/connexion-db.php";

// ================================
// PROTECTION CSRF
// ================================

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// ================================
// VÉRIFICATION DE CONNEXION
// ================================

if (!isset($_SESSION["utilisateur_id"])) {
    header("Location: ../connexion.php");
    exit;
}

// ================================
// VARIABLES
// ================================

$erreur = "";
$succes = "";

$nom_projet = "";
$type_maison = "";
$nombre_etages = "";
$nombre_chambres = "";
$surface = "";
$budget = "";
$description = "";

// ================================
// TRAITEMENT DU FORMULAIRE
// ================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // ================================
    // VÉRIFICATION CSRF
    // ================================

    if (
        !isset($_POST["csrf_token"]) ||
        !is_string($_POST["csrf_token"]) ||
        !hash_equals(
            $_SESSION["csrf_token"],
            $_POST["csrf_token"]
        )
    ) {

        $erreur = "Requête invalide. Veuillez réessayer.";

    } else {

        // ================================
        // RÉCUPÉRATION DES DONNÉES
        // ================================

        $nom_projet = trim(
            $_POST["nom_projet"] ?? ""
        );

        $type_maison = trim(
            $_POST["type_maison"] ?? ""
        );

        $nombre_etages = (int) (
            $_POST["nombre_etages"] ?? 0
        );

        $nombre_chambres = (int) (
            $_POST["nombre_chambres"] ?? 0
        );

        $surface = (float) (
            $_POST["surface"] ?? 0
        );

        $budget = (float) (
            $_POST["budget"] ?? 0
        );

        $description = trim(
            $_POST["description"] ?? ""
        );

        // ================================
        // TYPES DE MAISON AUTORISÉS
        // ================================

        $types_maison_autorises = [
            "Villa",
            "Maison familiale",
            "Maison moderne",
            "Duplex",
            "Immeuble"
        ];

        // ================================
        // VALIDATION
        // ================================

        if (
            $nom_projet === "" ||
            $type_maison === "" ||
            !in_array(
                $type_maison,
                $types_maison_autorises,
                true
            ) ||
            $nombre_etages < 1 ||
            $nombre_chambres < 1 ||
            $surface <= 0 ||
            $budget < 0
        ) {

            $erreur =
                "Veuillez remplir correctement les champs obligatoires.";

        } else {

            // ================================
            // INSERTION DU PROJET
            // ================================

            $requete = $connexion->prepare("
                INSERT INTO projets
                (
                    utilisateur_id,
                    nom_projet,
                    type_maison,
                    nombre_etages,
                    nombre_chambres,
                    surface,
                    budget,
                    description
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $requete->execute([
                (int) $_SESSION["utilisateur_id"],
                $nom_projet,
                $type_maison,
                $nombre_etages,
                $nombre_chambres,
                $surface,
                $budget,
                $description
            ]);

            $succes =
                "Votre projet a été créé avec succès !";

            // ================================
            // VIDER LES CHAMPS
            // ================================

            $nom_projet = "";
            $type_maison = "";
            $nombre_etages = "";
            $nombre_chambres = "";
            $surface = "";
            $budget = "";
            $description = "";
        }
    }
}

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
        Créer un nouveau projet - SAMA PLAN
    </title>

    <link
        rel="stylesheet"
        href="../css/style.css?v=6"
    >

    <style>

        /* =====================================================
           PAGE CRÉATION PROJET
        ===================================================== */

        .nouveau-projet-page {

            max-width: 900px;

            margin: 0 auto;

            padding: 30px 20px 60px;
        }


        /* =====================================================
           EN-TÊTE
        ===================================================== */

        .nouveau-projet-header {

            background:
                linear-gradient(
                    135deg,
                    #0f766e,
                    #115e59
                );

            color: white;

            padding: 35px;

            border-radius: 18px;

            margin-bottom: 25px;

            box-shadow:
                0 10px 25px
                rgba(0, 0, 0, 0.12);
        }


        .nouveau-projet-header h1 {

            margin: 0 0 10px;

            font-size: 32px;
        }


        .nouveau-projet-header p {

            margin: 0;

            font-size: 16px;

            opacity: 0.95;
        }


        /* =====================================================
           CARTE FORMULAIRE
        ===================================================== */

        .formulaire-projet {

            background: white;

            padding: 30px;

            border-radius: 18px;

            box-shadow:
                0 5px 18px
                rgba(0, 0, 0, 0.08);
        }


        /* =====================================================
           MESSAGES
        ===================================================== */

        .message {

            padding: 15px 18px;

            border-radius: 10px;

            margin-bottom: 20px;

            font-weight: bold;
        }


        .message.erreur {

            background: #fee2e2;

            color: #991b1b;

            border: 1px solid #fecaca;
        }


        .message.succes {

            background: #dcfce7;

            color: #166534;

            border: 1px solid #bbf7d0;
        }


        /* =====================================================
           FORMULAIRE
        ===================================================== */

        .form-group {

            margin-bottom: 20px;
        }


        .form-group label {

            display: block;

            margin-bottom: 8px;

            color: #1f2937;

            font-weight: bold;
        }


        .form-group input,
        .form-group select,
        .form-group textarea {

            width: 100%;

            box-sizing: border-box;

            padding: 12px 14px;

            border: 1px solid #d1d5db;

            border-radius: 10px;

            background: #f9fafb;

            font-size: 15px;

            font-family: inherit;

            transition: 0.2s;
        }


        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {

            outline: none;

            border-color: #0f766e;

            box-shadow:
                0 0 0 3px
                rgba(15, 118, 110, 0.12);

            background: white;
        }


        .form-group textarea {

            resize: vertical;

            min-height: 130px;
        }


        /* =====================================================
           GRILLE
        ===================================================== */

        .form-grid {

            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 18px;
        }


        /* =====================================================
           BOUTON CRÉER
        ===================================================== */

        .btn-creer {

            width: 100%;

            border: none;

            background: #0f766e;

            color: white;

            padding: 14px 20px;

            border-radius: 10px;

            font-size: 16px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.2s;
        }


        .btn-creer:hover {

            background: #115e59;

            transform: translateY(-2px);
        }


        /* =====================================================
           NAVIGATION
        ===================================================== */

        .navigation-projet {

            display: flex;

            justify-content: space-between;

            gap: 15px;

            margin-top: 25px;

            flex-wrap: wrap;
        }


        .navigation-projet a {

            display: inline-block;

            padding: 11px 18px;

            background: white;

            color: #0f766e;

            border: 1px solid #d1d5db;

            border-radius: 10px;

            text-decoration: none;

            font-weight: bold;

            transition: 0.2s;
        }


        .navigation-projet a:hover {

            background: #f0fdfa;

            transform: translateY(-2px);
        }


        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 650px) {

            .nouveau-projet-page {

                padding:
                    20px
                    12px
                    40px;
            }


            .nouveau-projet-header {

                padding: 25px 20px;
            }


            .nouveau-projet-header h1 {

                font-size: 26px;
            }


            .formulaire-projet {

                padding: 22px 18px;
            }


            .form-grid {

                grid-template-columns: 1fr;
            }


            .navigation-projet {

                flex-direction: column;
            }


            .navigation-projet a {

                width: 100%;

                box-sizing: border-box;

                text-align: center;
            }

        }

    </style>

</head>


<body>

<div class="nouveau-projet-page">


    <!-- =====================================================
         EN-TÊTE
    ====================================================== -->

    <div class="nouveau-projet-header">

        <h1>
            🏠 Créer un nouveau projet
        </h1>

        <p>
            Décrivez votre projet de construction
            afin de commencer sa préparation.
        </p>

    </div>


    <!-- =====================================================
         FORMULAIRE
    ====================================================== -->

    <div class="formulaire-projet">


        <!-- MESSAGE ERREUR -->

        <?php if ($erreur !== ""): ?>

            <div class="message erreur">

                ❌

                <?php echo htmlspecialchars(
                    $erreur,
                    ENT_QUOTES,
                    "UTF-8"
                ); ?>

            </div>

        <?php endif; ?>


        <!-- MESSAGE SUCCÈS -->

        <?php if ($succes !== ""): ?>

            <div class="message succes">

                ✅

                <?php echo htmlspecialchars(
                    $succes,
                    ENT_QUOTES,
                    "UTF-8"
                ); ?>

            </div>

        <?php endif; ?>


        <!-- FORMULAIRE -->

        <form
            method="POST"
            action=""
        >


            <!-- TOKEN CSRF -->

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars(
                    $_SESSION["csrf_token"],
                    ENT_QUOTES,
                    "UTF-8"
                ); ?>"
            >


            <!-- NOM DU PROJET -->

            <div class="form-group">

                <label for="nom_projet">
                    Nom du projet
                </label>

                <input
                    type="text"
                    id="nom_projet"
                    name="nom_projet"
                    value="<?php echo htmlspecialchars(
                        $nom_projet,
                        ENT_QUOTES,
                        "UTF-8"
                    ); ?>"
                    maxlength="150"
                    placeholder="Exemple : Maison familiale"
                    required
                >

            </div>


            <!-- TYPE DE MAISON -->

            <div class="form-group">

                <label for="type_maison">
                    Type de maison
                </label>

                <select
                    id="type_maison"
                    name="type_maison"
                    required
                >

                    <option value="">
                        -- Sélectionner un type --
                    </option>


                    <option
                        value="Villa"
                        <?php echo
                            $type_maison === "Villa"
                            ? "selected"
                            : "";
                        ?>
                    >
                        Villa
                    </option>


                    <option
                        value="Maison familiale"
                        <?php echo
                            $type_maison === "Maison familiale"
                            ? "selected"
                            : "";
                        ?>
                    >
                        Maison familiale
                    </option>


                    <option
                        value="Maison moderne"
                        <?php echo
                            $type_maison === "Maison moderne"
                            ? "selected"
                            : "";
                        ?>
                    >
                        Maison moderne
                    </option>


                    <option
                        value="Duplex"
                        <?php echo
                            $type_maison === "Duplex"
                            ? "selected"
                            : "";
                        ?>
                    >
                        Duplex
                    </option>


                    <option
                        value="Immeuble"
                        <?php echo
                            $type_maison === "Immeuble"
                            ? "selected"
                            : "";
                        ?>
                    >
                        Immeuble
                    </option>

                </select>

            </div>


            <!-- CHAMPS EN GRILLE -->

            <div class="form-grid">


                <!-- NOMBRE D'ÉTAGES -->

                <div class="form-group">

                    <label for="nombre_etages">
                        Nombre d'étages
                    </label>

                    <input
                        type="number"
                        id="nombre_etages"
                        name="nombre_etages"
                        value="<?php echo htmlspecialchars(
                            (string) $nombre_etages,
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>"
                        min="1"
                        required
                    >

                </div>


                <!-- NOMBRE DE CHAMBRES -->

                <div class="form-group">

                    <label for="nombre_chambres">
                        Nombre de chambres
                    </label>

                    <input
                        type="number"
                        id="nombre_chambres"
                        name="nombre_chambres"
                        value="<?php echo htmlspecialchars(
                            (string) $nombre_chambres,
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>"
                        min="1"
                        required
                    >

                </div>


                <!-- SURFACE -->

                <div class="form-group">

                    <label for="surface">
                        Surface (m²)
                    </label>

                    <input
                        type="number"
                        id="surface"
                        name="surface"
                        value="<?php echo htmlspecialchars(
                            (string) $surface,
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>"
                        min="1"
                        step="0.01"
                        placeholder="Exemple : 150"
                        required
                    >

                </div>


                <!-- BUDGET -->

                <div class="form-group">

                    <label for="budget">
                        Budget (FCFA)
                    </label>

                    <input
                        type="number"
                        id="budget"
                        name="budget"
                        value="<?php echo htmlspecialchars(
                            (string) $budget,
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>"
                        min="0"
                        step="0.01"
                        placeholder="Exemple : 15000000"
                        required
                    >

                </div>

            </div>


            <!-- DESCRIPTION -->

            <div class="form-group">

                <label for="description">
                    Description du projet
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="6"
                    maxlength="2000"
                    placeholder="Décrivez votre projet de maison..."
                ><?php echo htmlspecialchars(
                    $description,
                    ENT_QUOTES,
                    "UTF-8"
                ); ?></textarea>

            </div>


            <!-- BOUTON -->

            <button
                type="submit"
                class="btn-creer"
            >
                🏠 Créer le projet
            </button>

        </form>

    </div>


    <!-- =====================================================
         NAVIGATION
    ====================================================== -->

    <div class="navigation-projet">

        <a href="mes-projets.php">
    ← Retour à mes projets
</a>

        <a href="../dashboard.php">
            🏠 Retour au dashboard
        </a>

    </div>

</div>

</body>

</html>



