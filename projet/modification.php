<?php

session_start();

require_once "../includes/connexion-db.php";


/*
 * Protection CSRF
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
 * Variables
 */
$erreur = "";
$message = "";

$nom_projet = "";
$type_maison = "";
$nombre_etages = "";
$nombre_chambres = "";
$surface = "";
$budget = "";
$description = "";


/*
 * Vérifier l'identifiant du projet
 */
if (
    !isset($_GET["id"]) ||
    !is_numeric($_GET["id"])
) {
    die("Projet invalide. L'identifiant du projet est manquant.");
}

$id = (int) $_GET["id"];

if ($id <= 0) {
    die("Projet invalide.");
}


/*
 * Types de maison autorisés
 */
$types_maison_autorises = [
    "Villa",
    "Maison familiale",
    "Maison moderne",
    "Duplex",
    "Immeuble"
];


/*
 * Récupérer uniquement le projet
 * appartenant à l'utilisateur connecté
 */
$requete = $connexion->prepare(
    "SELECT *
     FROM projets
     WHERE id = ?
     AND utilisateur_id = ?
     LIMIT 1"
);

$requete->execute([
    $id,
    $utilisateur_id
]);

$projet = $requete->fetch(PDO::FETCH_ASSOC);


/*
 * Vérifier que le projet existe
 */
if (!$projet) {
    die("Projet introuvable.");
}


/*
 * Remplir les champs avec les données existantes
 */
$nom_projet = $projet["nom_projet"];
$type_maison = $projet["type_maison"];
$nombre_etages = $projet["nombre_etages"];
$nombre_chambres = $projet["nombre_chambres"];
$surface = $projet["surface"];
$budget = $projet["budget"];
$description = $projet["description"];


/*
 * Traitement du formulaire
 */
if ($_SERVER["REQUEST_METHOD"] === "POST") {


    /*
     * Vérification CSRF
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

        $erreur = "Requête invalide. Veuillez réessayer.";

    } else {


        /*
         * Récupération sécurisée des données
         */
        $nom_projet = isset($_POST["nom_projet"])
            && is_string($_POST["nom_projet"])
            ? trim($_POST["nom_projet"])
            : "";

        $type_maison = isset($_POST["type_maison"])
            && is_string($_POST["type_maison"])
            ? trim($_POST["type_maison"])
            : "";

        $nombre_etages_brut = $_POST["nombre_etages"] ?? "";

        $nombre_chambres_brut = $_POST["nombre_chambres"] ?? "";

        $surface_brute = $_POST["surface"] ?? "";

        $budget_brut = $_POST["budget"] ?? "";

        $description = isset($_POST["description"])
            && is_string($_POST["description"])
            ? trim($_POST["description"])
            : "";


        /*
         * Vérifier que les valeurs numériques
         * sont bien numériques
         */
        if (
            !is_numeric($nombre_etages_brut) ||
            !is_numeric($nombre_chambres_brut) ||
            !is_numeric($surface_brute) ||
            !is_numeric($budget_brut)
        ) {

            $erreur = "Les valeurs numériques sont invalides.";

        } else {

            $nombre_etages = (int) $nombre_etages_brut;

            $nombre_chambres = (int) $nombre_chambres_brut;

            $surface = (float) $surface_brute;

            $budget = (float) $budget_brut;


            /*
             * Validation du nom
             */
            if ($nom_projet === "") {

                $erreur = "Le nom du projet est obligatoire.";

            } elseif (mb_strlen($nom_projet) > 150) {

                $erreur = "Le nom du projet est trop long.";

            /*
             * Validation du type
             */
            } elseif (
                !in_array(
                    $type_maison,
                    $types_maison_autorises,
                    true
                )
            ) {

                $erreur = "Le type de maison sélectionné est invalide.";

            /*
             * Validation des nombres
             */
            } elseif ($nombre_etages < 1) {

                $erreur = "Le nombre d'étages doit être supérieur à 0.";

            } elseif ($nombre_chambres < 1) {

                $erreur = "Le nombre de chambres doit être supérieur à 0.";

            } elseif ($surface <= 0) {

                $erreur = "La surface doit être supérieure à 0.";

            } elseif ($budget < 0) {

                $erreur = "Le budget ne peut pas être négatif.";

            /*
             * Validation de la description
             */
            } elseif (mb_strlen($description) > 2000) {

                $erreur = "La description est trop longue.";

            } else {


                /*
                 * Modifier uniquement le projet
                 * appartenant à l'utilisateur connecté
                 */
                $requete = $connexion->prepare(
                    "UPDATE projets
                     SET
                        nom_projet = ?,
                        type_maison = ?,
                        nombre_etages = ?,
                        nombre_chambres = ?,
                        surface = ?,
                        budget = ?,
                        description = ?
                     WHERE id = ?
                     AND utilisateur_id = ?"
                );

                $requete->execute([
                    $nom_projet,
                    $type_maison,
                    $nombre_etages,
                    $nombre_chambres,
                    $surface,
                    $budget,
                    $description,
                    $id,
                    $utilisateur_id
                ]);


                /*
                 * Nouveau token après modification
                 */
                $_SESSION["csrf_token"] = bin2hex(
                    random_bytes(32)
                );


                $message =
                    "Votre projet a été modifié avec succès !";
            }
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
        Modifier le projet - SAMA PLAN
    </title>

    <link
        rel="stylesheet"
        href="../css/style.css?v=2"
    >

</head>

<body>

<div class="container">

    <h1>
        ✏️ Modifier le projet
    </h1>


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


    <?php if ($message !== ""): ?>

        <div class="message succes">

            ✅
            <?php echo htmlspecialchars(
                $message,
                ENT_QUOTES,
                "UTF-8"
            ); ?>

        </div>

    <?php endif; ?>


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


        <!-- NOM DU PROJET -->

        <div class="form-group">

            <label for="nom_projet">
                🏠 Nom du projet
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
                required
            >

        </div>


        <!-- TYPE DE MAISON -->

        <div class="form-group">

            <label for="type_maison">
                🏠 Type de maison
            </label>

            <select
                id="type_maison"
                name="type_maison"
                required
            >

                <option value="">
                    -- Sélectionner un type --
                </option>


                <?php foreach (
                    $types_maison_autorises
                    as $type
                ): ?>

                    <option
                        value="<?php echo htmlspecialchars(
                            $type,
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>"
                        <?php
                        echo (
                            $type_maison === $type
                        )
                            ? "selected"
                            : "";
                        ?>
                    >

                        <?php echo htmlspecialchars(
                            $type,
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <!-- NOMBRE D'ÉTAGES -->

        <div class="form-group">

            <label for="nombre_etages">
                🏢 Nombre d'étages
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
                step="1"
                required
            >

        </div>


        <!-- NOMBRE DE CHAMBRES -->

        <div class="form-group">

            <label for="nombre_chambres">
                🛏️ Nombre de chambres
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
                step="1"
                required
            >

        </div>


        <!-- SURFACE -->

        <div class="form-group">

            <label for="surface">
                📐 Surface (m²)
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
                required
            >

        </div>


        <!-- BUDGET -->

        <div class="form-group">

            <label for="budget">
                💰 Budget (FCFA)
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
                required
            >

        </div>


        <!-- DESCRIPTION -->

        <div class="form-group">

            <label for="description">
                📝 Description du projet
            </label>

            <textarea
                id="description"
                name="description"
                rows="6"
                maxlength="2000"
            ><?php echo htmlspecialchars(
                $description,
                ENT_QUOTES,
                "UTF-8"
            ); ?></textarea>

        </div>


        <!-- BOUTON -->

        <button type="submit">
            💾 Enregistrer les modifications
        </button>

    </form>


    <p>

        <a href="details.php?id=<?php echo (int) $id; ?>">
            ← Retour aux détails du projet
        </a>

    </p>


    <p>

        <a href="mes-projets.php">
            📋 Retour à mes projets
        </a>

    </p>

</div>

</body>

</html>


