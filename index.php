<?php
$arrayEncryption = [];
$letters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z'];

for ($i = 0; $i < 26; $i++) {
    $arrayEncryption[$letters[$i]] = $i;
}
?>

<?php
$encryptedMessage = '';
$decryptedMessage = '';
$displayTableau = false;

if ($_POST) {
    $messageToEncrypt = isset($_POST['messageToEncrypt']) ? strtoupper($_POST['messageToEncrypt']) : '';
    $messageToDecrypt = isset($_POST['messageToDecrypt']) ? strtoupper($_POST['messageToDecrypt']) : '';
    $cleanedMessageToEncrypt = preg_replace('/[^A-Z]/', '', $messageToEncrypt);
    $cleanedMessageToDecrypt = preg_replace('/[^A-Z]/', '', $messageToDecrypt);
    $pasEncrypt = (int) isset($_POST['pasEncrypt']) ? $_POST['pasEncrypt'] : 3;
    $pasDecrypt = (int) isset($_POST['pasDecrypt']) ? $_POST['pasDecrypt'] : 3;

    $lenMessageToEncrypt = strlen($cleanedMessageToEncrypt);
    $lenMessageToDecrypt = strlen($cleanedMessageToDecrypt);

    if ($messageToDecrypt) {
        for ($i = 0; $i < $lenMessageToDecrypt; $i++) {
            $valueToDecrypt = $arrayEncryption[$cleanedMessageToDecrypt[$i]] - $pasDecrypt;

            while ($valueToDecrypt < 0) {
                $valueToDecrypt += 26;
            }

            $letterDecrypted = array_search($valueToDecrypt, $arrayEncryption);
            $decryptedMessage .= $letterDecrypted;
        }
        // die($decryptedMessage);
    }

    if ($messageToEncrypt) {
        for ($t = 0; $t < $lenMessageToEncrypt; $t++) {
            $valueToEncrypt = $arrayEncryption[$cleanedMessageToEncrypt[$t]] + $pasEncrypt;
            while ($valueToEncrypt >= 26) {
                $valueToEncrypt -= 26;
            }

            $letterEncrypted = array_search($valueToEncrypt, $arrayEncryption);

            $encryptedMessage .= $letterEncrypted;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Cyber Encrypt</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="wrapper">
        <header class="topbar">
            <h1 class="logo">&lt;CYBER/&gt;</h1>
            <nav class="nav">
                <a href="#tableau">TABLEAU</a>
                <a href="#about">A PROPOS</a>
            </nav>
        </header>

        <section class="hero">
            <div>
                <h1>Gardons les secrets secrets</h1>
                <p>Besoin d'envoyer un message secret ? Nous nous assurons que vos messages restent confidentiels. Tout
                    ce que vous avez à faire, c'est de saisir votre message, choisir un pas de chiffrement et cliquer
                    sur Chiffrer.</p>
            </div>
        </section>

        <section>
            <article class="glass content">
                <form action="index.php" method="post">
                    <div class="form-panel">
                        <div class="field">
                            <label for="messageToEncrypt">Message à chiffrer</label>
                            <input type="text" id="messageToEncrypt" name="messageToEncrypt" placeholder="Je t'aime"
                                required />
                        </div>
                        <div class="field">
                            <label for="pasEncrypt">Pas de chiffrement</label>
                            <input type="number" id="pasEncrypt" name="pasEncrypt" min="1" max="100" value="3" />
                        </div>
    
                        <div class="result">
                            <?php if ($encryptedMessage): ?>
                                <?= "Message crypté : $encryptedMessage" ?>
                                <button class="copy" id="copyEncryptedMessage" type="button"
                                    onclick="copyToClipboard()">Copier</button>
                            <?php else: ?>
                                Entrez un texte et appuyez sur Chiffrer.
                            <?php endif; ?>
                        </div>
                    </div>
    
                    <div class="submit-wrap">
                        <button type="submit" class="submit">CHIFFRER</button>
                    </div>
                </form>
            </article>
            <p>C'est vous qui avez reçu le message chiffré ? Ne vous en faites, nous avons toujours la solution !</p>
            <article class="glass content">
                <form action="index.php" method="post">
                    <div class="form-panel">
                        <div class="field">
                            <label for="messageToDecrypt">Message à déchiffrer</label>
                            <input type="text" id="messageToDecrypt" name="messageToDecrypt" placeholder="MHWDLPH"
                                required />
                        </div>
                        <div class="field">
                            <label for="pasDecrypt">Pas de déchiffrement</label>
                            <input type="number" id="pasDecrypt" name="pasDecrypt" min="1" max="100" value="3" />
                        </div>
    
                        <div class="result">
                            <?php if ($decryptedMessage): ?>
                                <?= "Message décrypté : $decryptedMessage" ?>
                                <button class="copy" id="copyDecryptedMessage" type="button"
                                    onclick="copyToClipboard()">Copier</button>
                            <?php else: ?>
                                Entrez un texte et appuyez sur Déchiffrer.
                            <?php endif; ?>
                        </div>
                    </div>
    
                    <div class="submit-wrap">
                        <button type="submit" class="submit">DÉCHIFFRER</button>
                    </div>
                </form>
            </article>
        </section>

        <section id="tableau">
            <div>
                <h2>Tableau de chiffrement</h2>
                <table class="tableau">
                    <tr>
                        <th>Lettre</th>
                        <?php foreach ($letters as $letter): ?>
                            <td><?= $letter ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th>Valeur</th>
                        <?php foreach ($letters as $letter): ?>
                            <td><?= $arrayEncryption[$letter] ?></td>
                        <?php endforeach; ?>
                    </tr>
                </table>
            </div>
        </section>

        <section id="about">
            <div>
                <h2>A propos</h2>
                <p>Ce projet a été réalisé dans le cadre d'un projet de cours des méthodes de sécurisation des données. L'objectif était de
                    créer une application de chiffrement et de déchiffrement de messages en utilisant le chiffrement de
                    César. Le code source est disponible sur <a href="https://github.com/Vincent-Tshipamba/chiffrement-de-cesar"
                        target="_blank">GitHub</a>.</p>
            </div>
        </section>
    </div>

    <script>
        function copyToClipboard() {
            const text = "<?= $encryptedMessage ?>";
            navigator.clipboard.writeText(text).then(() => {
                alert("Message copié dans le presse-papiers !");
            }).catch(err => {
                alert("Erreur lors de la copie : ", err);
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            const tableauLink = document.querySelector('.nav a[href="#tableau"]');
            const aboutLink = document.querySelector('.nav a[href="#about"]');
            const tableauSection = document.getElementById('tableau');
            const aboutSection = document.getElementById('about');

            tableauLink.addEventListener('click', (e) => {
                e.preventDefault();
                tableauSection.scrollIntoView({ behavior: 'smooth' });
            });

            aboutLink.addEventListener('click', (e) => {
                e.preventDefault();
                aboutSection.scrollIntoView({ behavior: 'smooth' });
            });
        })
    </script>
</body>

</html>