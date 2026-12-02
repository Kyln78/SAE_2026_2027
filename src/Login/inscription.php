<?php
require '../includes/auth.php';
require '../includes/db.php';

if (estConnecte()) {
    header('Location: index.php');
    exit;
}

$titre = 'MBC – Inscription';
$page  = 'inscription';
$racine = '../';

$erreur = '';
$identifiant = trim($_GET['identifiant'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = trim($_POST['identifiant'] ?? '');
    $mdp         = $_POST['password'] ?? '';
    $mdp2        = $_POST['password2'] ?? '';

    if ($identifiant === '' || $mdp === '') {
        $erreur = 'Veuillez remplir tous les champs.';
    } elseif ($mdp !== $mdp2) {
        $erreur = 'Les mots de passe ne correspondent pas.';
    } elseif (($_POST['captcha_valide'] ?? '0') !== '1') {
        $erreur = 'Veuillez valider le captcha correctement.';
    } else {
        $connexion = connecter();
        if (!$connexion) {
            $erreur = 'Erreur de connexion à la base de données.';
        } elseif (trouverUtilisateur($connexion, $identifiant)) {
            $erreur = 'Cet identifiant est déjà utilisé.';
            deconnecter($connexion);
        } else {
            $id = creerUtilisateur($connexion, $identifiant, $mdp);
            deconnecter($connexion);

            if ($id === false) {
                $erreur = "Erreur lors de la création du compte.";
            } else {
                connecterUtilisateur((int) $id, $identifiant, 'user', true);
                header('Location: utilisateur.php');
                exit;
            }
        }
    }
}

include '../includes/header.php';
?>

    <main>
        <h1>Créer un compte</h1>

        <?php if ($erreur): ?>
            <p class="erreur" style="color:#c0392b;"><?= e($erreur) ?></p>
        <?php endif; ?>

        <form action="inscription.php" method="post" id="formInscription">
            <fieldset>
                <legend>Nouveau compte</legend>
                <label for="identifiant">Identifiant :</label><br>
                <input type="text" id="identifiant" name="identifiant" value="<?= e($identifiant) ?>" maxlength="50" required><br><br>
                <label for="password">Mot de passe :</label><br>
                <input type="password" id="password" name="password" minlength="6" required><br><br>

                <label for="password2">Confirmer le mot de passe :</label><br>
                <input style="margin-bottom: 10px" type="password" id="password2" name="password2" minlength="6" required><br><br>

                <div class="captcha-box" style="margin-bottom: 15px; border: 1px solid #ccc; padding: 10px;">
                    <h3 id="consigne" style="margin-top:0;">Chargement...</h3>
                    <div class="grille" id="grilleCaptcha" style="display: grid; grid-template-columns: repeat(3, 40px); gap: 5px; margin-bottom: 10px;"></div>
                    <button type="button" class="button-captcha" onclick="verifierCaptchaJS()">Valider le captcha</button>
                    <div id="resultat" style="margin-top: 5px; font-weight: bold;"></div>
                </div>
                <input type="hidden" name="captcha_valide" id="captchaValide" value="0">

                <button type="submit" id="btnSubmit">Créer mon compte</button>
            </fieldset>
        </form>
        <script>
            const banqueElements = [
                { type: "chat", symbole: "🐱" },
                { type: "voiture", symbole: "🚗" },
                { type: "arbre", symbole: "🌳" },
                { type: "maison", symbole: "🏠" },
                { type: "étoile", symbole: "⭐" },
                { type: "fusée", symbole: "🚀" },
                { type: "fleur", symbole: "🌸" },
                { type: "pizza", symbole: "🍕" },
                { type: "chien", symbole: "🐶" },
                { type: "lapin", symbole: "🐰" },
                { type: "renard", symbole: "🦊" },
                { type: "ours", symbole: "🐻" },
                { type: "lion", symbole: "🦁" },
                { type: "grenouille", symbole: "🐸" },
                { type: "pingouin", symbole: "🐧" },
                { type: "papillon", symbole: "🦋" },
                { type: "pomme", symbole: "🍎" },
                { type: "banane", symbole: "🍌" },
                { type: "fraise", symbole: "🍓" },
                { type: "burger", symbole: "🍔" },
                { type: "glace", symbole: "🍦" },
                { type: "gâteau", symbole: "🎂" },
                { type: "cookie", symbole: "🍪" },
                { type: "croissant", symbole: "🥐" },
                { type: "soleil", symbole: "☀️" },
                { type: "lune", symbole: "🌙" },
                { type: "arc-en-ciel", symbole: "🌈" },
                { type: "feu", symbole: "🔥" },
                { type: "flocon", symbole: "❄️" },
                { type: "cactus", symbole: "🌵" },
                { type: "ballon", symbole: "⚽" },
                { type: "guitare", symbole: "🎸" },
                { type: "livre", symbole: "📚" },
                { type: "cadeau", symbole: "🎁" },
                { type: "couronne", symbole: "👑" },
                { type: "diamant", symbole: "💎" },
                { type: "robot", symbole: "🤖" },
                { type: "fantôme", symbole: "👻" },
                { type: "vélo", symbole: "🚲" },
                { type: "avion", symbole: "✈️" },
                { type: "bateau", symbole: "⛵" },
                { type: "train", symbole: "🚂" }
            ];

            let cibleActuelle = "";
            let grilleActuelle = [];

            function genererCaptcha() {
                const grilleDiv = document.getElementById("grilleCaptcha");
                const resultatDiv = document.getElementById("resultat");
                grilleDiv.innerHTML = "";
                resultatDiv.textContent = "";
                grilleActuelle = [];

                grilleDiv.style.display = "grid";
                grilleDiv.style.gridTemplateColumns = "repeat(5, 40px)";
                grilleDiv.style.gap = "5px";

                const indexCible = Math.floor(Math.random() * banqueElements.length);
                cibleActuelle = banqueElements[indexCible].type;
                document.getElementById("consigne").textContent = `Clique sur tous les : ${cibleActuelle}s`;

                const nombreTotalCases = 25;
                const nombreCibles = random_int(2, 25);

                for (let i = 0; i < nombreTotalCases; i++) {
                    let element;
                    if (i < nombreCibles) {
                        element = banqueElements[indexCible];
                    } else {
                        let rand;
                        do {
                            rand = Math.floor(Math.random() * banqueElements.length);
                        } while (rand === indexCible);
                        element = banqueElements[rand];
                    }
                    grilleActuelle.push(element);
                }

                grilleActuelle.sort(() => Math.random() - 0.5);

                grilleActuelle.forEach((item, index) => {
                    const caseDiv = document.createElement("div");
                    caseDiv.classList.add("case");
                    caseDiv.textContent = item.symbole;
                    caseDiv.style.width = "40px";
                    caseDiv.style.height = "40px";
                    caseDiv.style.display = "flex";
                    caseDiv.style.alignItems = "center";
                    caseDiv.style.justifyContent = "center";
                    caseDiv.style.fontSize = "20px";
                    caseDiv.style.border = "1px solid #999";
                    caseDiv.style.cursor = "pointer";
                    caseDiv.style.userSelect = "none";

                    caseDiv.onclick = function() {
                        caseDiv.classList.toggle("selectionnee");
                        if (caseDiv.classList.contains("selectionnee")) {
                            caseDiv.style.backgroundColor = "#d0e8ff";
                        } else {
                            caseDiv.style.backgroundColor = "transparent";
                        }
                    };

                    grilleDiv.appendChild(caseDiv);
                });
            }

            function verifierCaptchaJS() {
                const cases = document.querySelectorAll(".case");
                const resultatDiv = document.getElementById("resultat");
                let toutEstBon = true;

                cases.forEach((caseDiv, index) => {
                    const estSelectionnee = caseDiv.classList.contains("selectionnee");
                    const estLaCible = grilleActuelle[index].type === cibleActuelle;
                    if (estSelectionnee !== estLaCible) {
                        toutEstBon = false;
                    }
                });

                if (toutEstBon) {
                    resultatDiv.style.color = "green";
                    resultatDiv.textContent = "Bravo, tu es humain !";
                    document.getElementById("captchaValide").value = "1";
                } else {
                    resultatDiv.style.color = "red";
                    resultatDiv.textContent = "Raté ! Essaie encore.";
                    document.getElementById("captchaValide").value = "0";
                    setTimeout(genererCaptcha, 1000);
                }
            }

            window.onload = genererCaptcha;
        </script>
        <p>Déjà inscrit ? <a href="connexion.php">Se connecter</a></p>
    </main>

<?php include '../includes/footer.php'; ?>