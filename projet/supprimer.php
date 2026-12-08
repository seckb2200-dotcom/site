<?php

session_start();

require_once "../includes/connexion-db.php";


/*
 * Générer le token CSRF
 */
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}


/*
 * Vérifier la connexion utilisateur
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
 * Vérifier l'identifiant du projet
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
 * Vérifier que le projet appartient
 * bien à l'utilisateur connecté
 */
$requete = $connexion->prepare(
    "SELECT id, nom_projet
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
 * Projet inexistant ou non autorisé
 */
if (!$projet) {
    die("Projet introuvable.");
}


/*
 * Suppression uniquement en POST
 */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    /*
     * Vérifier le token CSRF
     */
    if (
        empty($_SESSION["csrf_token"]) ||
        !isset($_POST["csrf_token"]) ||
        !is_string($_POST["csrf_token"]) ||
        !hash_equals(
            $_SESSION["csrf_token"],
            $_POST["csrf_token"]
        )
    ) {
        die("Requête invalide. Veuillez réessayer.");
    }


    /*
     * Supprimer uniquement le projet
     * appartenant à l'utilisateur connecté
     */
    $requete = $connexion->prepare(
        "DELETE FROM projets
         WHERE id = ?
         AND utilisateur_id = ?"
    );

    $requete->execute([
        $projet_id,
        $utilisateur_id
    ]);


    /*
     * Régénérer le token CSRF
     */
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));


    /*
     * Retour aux projets
     */
    header("Location: mes-projets.php");
    exit;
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
        Supprimer le projet - SAMA PLAN
    </title>

    <link
        rel="stylesheet"
        href="../css/style.css?v=2"
    >

    <style>

        .suppression-container {

            width: 90%;
            max-width: 600px;

            margin: 70px auto;

            background: #ffffff;

            padding: 35px;

            border-radius: 12px;

            box-shadow:
                0 5px 20px
                rgba(0, 0, 0, 0.08);

            text-align: center;

        }


        .suppression-container h1 {

            color: #b91c1c;

            margin-bottom: 25px;

        }


        .suppression-container h2 {

            margin: 20px 0;

            color: #1f2937;

            word-break: break-word;

        }


        .avertissement {

            margin: 20px 0;

            padding: 15px;

            background: #fee2e2;

            border: 1px solid #fecaca;

            border-radius: 8px;

            color: #991b1b;

            font-weight: bold;

        }


        .actions {

            display: flex;

            justify-content: center;

            flex-wrap: wrap;

            gap: 12px;

            margin-top: 25px;

        }


        .actions button,

        .actions a {

            display: inline-block;

            padding: 12px 20px;

            border-radius: 8px;

            border: none;

            text-decoration: none;

            font-size: 15px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.2s;

        }


        .btn-danger {

            background: #dc2626;

            color: #ffffff;

        }


        .btn-danger:hover {

            background: #b91c1c;

        }


        .btn-retour {

            background: #f1f2f6;

            color: #222;

        }


        .btn-retour:hover {

            background: #ddd;

        }


        @media (max-width: 600px) {

            .suppression-container {

                width: 94%;

                margin: 30px auto;

                padding: 22px;

            }


            .actions {

                flex-direction: column;

            }


            .actions button,

            .actions a {

                width: 100%;

                text-align: center;

            }

        }

    </style>

</head>


<body>


<div class="suppression-container">


    <h1>
        🗑️ Supprimer le projet
    </h1>


    <p>
        Êtes-vous sûr de vouloir supprimer le projet :
    </p>


    <h2>

        <?php echo htmlspecialchars(
            $projet["nom_projet"],
            ENT_QUOTES,
            "UTF-8"
        ); ?>

    </h2>


    <div class="avertissement">

        ⚠️ Attention : cette action est irréversible.

    </div>


    <form
        method="POST"
        action=""
    >

        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo htmlspecialchars(
                $_SESSION["csrf_token"],
                ENT_QUOTES,
                "UTF-8"
            ); ?>"
        >


        <div class="actions">

            <button
                type="submit"
                class="btn-danger"
            >
                🗑️ Oui, supprimer le projet
            </button>


            <a
                href="details.php?id=<?php echo (int) $projet_id; ?>"
                class="btn-retour"
            >
                ← Annuler
            </a>

        </div>

    </form>


</div>


</body>

</html>

