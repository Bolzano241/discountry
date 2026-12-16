<?php
/**
 * Mentions légales : un registre où l'on retrouve vite une information précise.
 * Les valeurs « À COMPLÉTER » (l'hébergeur) doivent être renseignées par l'équipe (ne rien inventer).
 */

$dateMiseAJour = '13 décembre 2026'; // DATE DE MAQUETTE
$infosLegales = [
    'membres'           => 'Cédric Billard de Saint Laumer, Timothy Chung Fook Yan, Maëlle Debard, Mouhammed Diop, Olivier Dul et Patricia Moussonda Agyei',
    'responsable'       => '404 Studios',
    'email'             => '404Studios@gmail.com',
    'hebergeur_nom'     => 'À COMPLÉTER',
    'hebergeur_adresse' => 'À COMPLÉTER',
    'hebergeur_tel'     => 'À COMPLÉTER',
];
$creditsPhotos = [
    // une entrée par photo de tiers réellement utilisée sur le site :
    // ['lieu' => '…', 'auteur' => '…', 'licence' => '…', 'source' => 'https://…'],
];
?>
<div class="page-mentions">

    <header class="entete-page">
        <p class="surtitre">Discountry · informations légales</p>
        <h1>Mentions légales</h1>
        <p class="date-maj">Dernière mise à jour : <?= e($dateMiseAJour) ?></p>
    </header>

    <section class="groupe-mentions">
        <h2>Qui édite Discountry</h2>
        <dl class="registre">
            <div>
                <dt>Éditeur</dt>
                <dd>
                    <span class="nom-editeur"><!-- Logo 404 Studios : dessin SVG intégré à la page, aucun fichier image à déposer -->
                    <svg class="logo-editeur" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 480 243.3" width="96" height="49" aria-hidden="true" focusable="false"><path fill="#1f1f1f" fill-rule="evenodd" d="M163.1 182.0L162.9 183.2L164.9 183.2L166.6 183.6L168.2 185.0L169.0 188.0L169.0 218.8L168.4 221.3L167.4 222.5L166.3 223.1L162.9 223.5L162.9 224.5L181.7 224.5L181.7 223.5L181.3 223.3L178.3 223.1L176.9 222.3L176.1 221.1L175.7 219.4L175.5 216.4L175.7 187.2L176.1 185.6L177.3 184.0L179.7 183.2L181.7 183.2L181.7 182.2ZM117.7 182.2L117.9 183.4L121.2 183.6L122.8 184.8L123.6 186.8L123.8 189.0L123.6 219.8L123.2 221.5L122.6 222.3L121.2 223.1L118.1 223.3L117.7 223.5L117.7 224.5L142.6 224.5L145.1 224.1L149.1 222.9L151.6 221.7L154.0 219.8L156.0 217.8L157.4 215.8L159.5 210.9L160.1 207.5L160.3 202.8L159.9 199.2L158.6 195.1L155.8 190.3L153.6 187.8L150.3 185.4L147.1 183.8L140.8 182.2ZM131.3 183.6L138.2 183.6L141.8 184.4L143.9 185.2L146.3 186.8L148.3 188.8L149.5 190.7L151.2 194.5L152.4 201.8L152.4 207.9L151.6 213.6L150.7 216.0L149.3 218.6L147.1 220.9L143.3 222.7L140.8 223.1L136.4 223.1L134.3 222.7L132.5 221.9L131.3 220.7L130.5 218.8L130.3 184.6ZM39.9 224.3L60.8 224.5L60.8 223.5L60.4 223.3L57.5 223.1L55.7 222.3L54.5 221.1L53.7 219.0L53.7 185.0L55.1 184.0L56.3 183.8L62.0 183.8L65.0 184.4L66.5 185.2L68.1 187.0L68.9 189.6L69.1 191.7L70.5 191.7L70.7 191.5L70.1 184.8L70.3 183.2L72.7 183.2L74.4 183.8L75.8 185.0L76.4 186.8L76.8 213.0L77.4 216.4L78.6 219.2L79.6 220.7L81.9 222.7L84.5 224.1L90.6 225.3L96.9 225.3L100.9 224.5L102.9 223.7L105.0 222.5L107.6 219.8L109.2 217.0L109.8 215.0L110.0 212.7L110.4 211.7L110.6 207.9L110.6 190.1L111.2 186.2L112.7 184.0L113.3 183.6L116.7 183.2L116.7 182.2L102.1 182.2L102.3 183.2L104.3 183.2L106.4 184.0L108.2 186.0L108.6 187.6L108.6 213.6L107.4 217.2L106.2 219.0L103.9 221.1L100.3 222.7L98.7 223.1L95.2 223.3L92.2 223.1L91.6 222.7L89.4 222.3L87.7 221.5L85.7 219.6L84.7 218.2L83.3 214.0L83.3 186.8L83.9 185.0L84.9 184.0L86.7 183.2L89.2 183.2L89.2 182.0L70.5 182.0L70.3 182.4L69.9 182.0L30.6 182.0L30.6 191.7L31.8 191.5L32.2 187.8L33.0 186.2L35.3 184.4L39.1 183.8L44.4 183.8L45.8 184.0L47.0 185.0L47.2 185.6L47.0 219.6L46.2 221.3L44.8 222.5L43.2 223.1L40.3 223.3L39.9 223.7ZM258.9 182.0L258.5 182.2L257.5 184.0L256.7 184.4L252.9 182.2L250.2 181.3L244.4 181.3L239.9 183.0L237.9 184.6L235.8 187.2L234.8 190.1L234.6 194.3L235.0 196.1L236.3 198.6L238.9 201.4L240.7 202.6L244.8 204.6L250.0 206.7L253.3 208.7L255.7 211.5L256.5 213.6L256.7 215.6L256.1 218.8L253.7 221.9L251.7 223.1L247.6 223.9L245.0 223.7L241.7 222.7L238.9 220.4L236.5 216.8L236.0 215.4L235.6 215.0L234.8 211.7L233.8 211.7L233.6 224.1L234.2 224.1L235.2 222.1L235.6 221.7L236.3 221.7L239.3 223.7L242.9 224.9L246.0 225.3L251.4 224.9L255.5 223.7L257.7 222.3L259.6 220.7L261.2 218.4L262.4 215.0L262.4 211.1L261.6 208.1L260.0 205.5L258.1 203.6L253.7 200.8L244.0 196.3L240.5 193.3L239.7 191.3L239.7 188.0L240.5 186.0L242.7 183.8L245.4 182.8L247.2 182.6L250.8 183.2L253.3 184.6L255.5 186.8L256.5 188.4L258.1 192.7L259.3 192.9L259.6 190.9ZM203.6 181.3L200.2 182.2L194.9 184.6L191.5 187.0L188.0 190.7L185.6 194.7L184.2 199.0L183.8 204.0L184.4 208.9L185.6 212.3L188.0 216.4L191.1 219.6L194.5 222.1L198.0 223.7L202.4 224.9L205.3 225.3L209.5 225.3L212.3 224.9L216.6 223.7L220.9 221.5L223.3 219.6L226.3 216.4L228.8 212.3L230.0 208.9L230.6 205.0L230.4 199.2L229.6 196.1L227.9 192.5L225.5 189.0L223.5 187.0L221.1 185.2L217.8 183.4L213.4 181.7L208.5 181.1ZM207.1 182.6L209.9 182.8L213.6 184.0L217.0 186.4L219.2 189.0L220.4 191.3L221.9 195.3L222.5 198.2L222.9 202.8L222.5 208.5L221.7 212.3L220.4 215.6L218.4 218.8L216.2 221.1L214.4 222.3L211.5 223.5L208.5 223.9L205.3 223.7L202.4 223.1L199.0 221.5L196.3 219.0L195.1 217.4L193.1 213.2L191.9 208.1L191.7 205.0L191.9 198.8L192.7 194.9L193.9 191.7L195.5 188.8L198.6 185.6L201.0 184.0L204.6 182.8ZM26.9 182.0L26.3 182.2L25.5 183.8L24.7 184.4L21.7 182.6L18.0 181.3L12.4 181.3L10.5 181.7L7.9 183.0L6.7 183.8L4.3 186.4L2.8 189.6L2.4 193.3L3.2 196.9L4.5 199.0L7.1 201.6L9.3 203.0L13.6 205.0L17.0 206.3L20.7 208.3L22.7 210.3L24.1 212.5L24.5 214.4L24.5 216.6L23.9 219.0L22.1 221.5L20.5 222.7L18.2 223.5L15.6 223.9L12.0 223.5L8.9 222.3L6.3 219.8L4.3 216.6L2.8 211.9L1.6 211.7L1.6 224.1L2.2 223.9L3.0 222.3L3.8 221.5L6.5 223.3L10.7 224.9L13.8 225.3L19.5 224.9L22.3 224.1L25.9 222.1L29.0 218.6L30.2 215.6L30.4 212.5L29.8 208.9L28.2 205.9L25.7 203.4L23.1 201.6L18.2 199.2L15.0 198.0L10.7 195.5L8.7 193.7L7.5 190.9L7.5 188.4L7.9 187.0L8.7 185.6L10.3 184.0L13.2 182.8L17.2 182.8L18.8 183.2L21.5 184.8L24.3 188.2L25.5 190.9L25.9 192.7L27.4 192.9ZM456.1 136.0L452.6 137.6L450.8 138.8L448.2 141.6L446.6 144.3L445.4 147.9L444.9 151.4L445.4 155.4L446.2 158.0L447.4 160.5L449.4 163.1L451.8 165.1L454.3 166.6L457.9 167.8L459.5 168.0L463.6 168.0L468.0 167.0L470.5 165.7L472.7 164.1L475.1 161.5L476.8 158.6L478.0 154.6L478.2 151.8L478.0 148.9L477.2 145.7L475.5 142.4L474.3 140.8L471.7 138.4L469.1 136.8L465.4 135.6L463.8 135.3L459.3 135.3ZM382.7 4.3L381.7 5.7L376.9 15.8L370.8 27.4L365.5 38.3L361.1 46.6L356.2 56.7L350.1 68.3L320.9 126.4L387.4 126.4L387.8 126.8L387.8 165.1L417.4 165.3L417.8 165.1L417.8 126.8L418.2 126.4L439.5 126.4L439.5 98.7L418.2 98.5L417.8 98.1L417.6 82.7L388.0 82.7L387.6 98.5L367.3 98.3L413.9 4.7L413.7 4.3ZM97.1 4.3L96.0 5.3L35.1 126.4L101.5 126.4L101.9 127.0L101.9 165.1L131.7 165.3L131.9 126.8L132.3 126.4L153.4 126.4L153.4 98.5L132.1 98.5L131.7 82.7L102.1 82.7L101.9 98.1L101.5 98.5L81.5 98.3L128.1 4.5ZM230.8 1.8L224.3 2.6L213.8 5.1L204.0 8.7L198.2 11.5L191.5 15.6L182.2 22.9L173.4 32.0L168.8 38.3L164.9 44.6L161.3 52.1L158.4 59.8L156.4 67.5L154.8 79.0L154.8 89.4L155.2 94.2L156.4 101.9L158.0 108.4L160.9 116.5L164.9 125.0L170.6 133.9L173.4 137.6L178.3 143.0L185.2 149.3L192.7 154.8L199.0 158.4L204.8 161.3L213.8 164.5L221.9 166.6L230.6 167.8L245.2 167.8L251.9 167.0L259.1 165.3L266.8 162.9L274.5 159.7L282.2 155.2L289.3 150.1L293.4 146.7L300.9 139.0L305.7 132.7L310.2 125.6L313.9 118.3L317.1 109.6L319.1 101.9L320.3 94.2L320.7 89.4L320.7 82.3L320.3 76.4L319.1 68.3L317.1 60.2L315.1 54.3L314.3 52.9L314.3 52.3L310.2 44.0L306.2 37.5L300.9 30.6L293.0 22.5L285.9 16.8L276.8 11.1L267.9 7.1L261.8 5.1L253.7 3.0L245.2 1.8ZM233.4 31.6L242.9 31.6L246.6 32.4L248.0 32.4L253.9 34.0L260.6 36.9L266.4 40.5L269.9 43.2L276.4 49.6L278.4 52.3L282.4 58.8L286.1 67.3L286.1 68.1L287.3 71.7L288.5 79.0L288.5 91.2L286.9 99.7L284.9 105.8L282.0 111.6L277.2 118.9L273.1 123.4L269.7 126.6L267.0 128.7L261.2 132.3L253.7 135.6L252.9 135.6L249.2 136.8L242.5 137.8L232.4 137.6L223.9 136.0L218.2 133.9L213.4 131.5L206.7 127.0L200.0 120.8L196.7 116.7L193.5 111.6L191.1 106.8L189.0 101.3L187.0 91.6L186.6 81.7L187.0 77.4L188.2 71.1L188.6 70.5L188.6 69.7L189.9 65.9L192.3 60.2L193.9 57.1L197.6 51.7L201.2 47.4L205.5 43.4L212.1 38.5L215.8 36.5L222.9 33.6L230.0 32.0L231.8 32.0Z"/><path d="M1.6 241.4H225.3" fill="none" stroke="#1f1f1f" stroke-width="1"/></svg> <strong>404 Studios</strong></span>
                    Équipe d'étudiants de l'ISEP (groupe G4E) : <?= e($infosLegales['membres']) ?>
                </dd>
            </div>
            <div>
                <dt>Responsable de la publication</dt>
                <dd><?= e($infosLegales['responsable']) ?></dd>
            </div>
            <div>
                <dt>Contact</dt>
                <dd><a href="mailto:<?= e($infosLegales['email']) ?>"><?= e($infosLegales['email']) ?></a> ou la page <a href="?route=contact">Contact</a></dd>
            </div>
            <div>
                <dt>Hébergement</dt>
                <dd>
                    <?= e($infosLegales['hebergeur_nom']) ?><br>
                    <?= e($infosLegales['hebergeur_adresse']) ?><br>
                    <?= e($infosLegales['hebergeur_tel']) ?>
                </dd>
            </div>
        </dl>
    </section>

    <section class="groupe-mentions">
        <h2>Propriété intellectuelle</h2>
        <p>Le nom Discountry, son logo, son identité visuelle, les textes rédigés par l'équipe et la sélection des lieux célèbres ont été créés par 404 Studios et lui appartiennent. Ils ne peuvent pas être reproduits ou réutilisés sans autorisation.</p>
        <p>Les photos et les textes publiés par les membres restent la propriété de leurs auteurs ; leurs conditions de publication sont décrites dans la rubrique « Contenus et droits » des <a href="?route=cgu#contenus">CGU</a>.</p>
    </section>

    <section class="groupe-mentions">
        <h2>Crédits</h2>
        <dl class="registre">
            <div>
                <dt>Conception et réalisation</dt>
                <dd>404 Studios</dd>
            </div>
            <div>
                <dt>Polices de caractères</dt>
                <dd>DM Sans et DM Serif Display, de Colophon Foundry, sous licence SIL Open Font License 1.1</dd>
            </div>
<?php if (!empty($creditsPhotos)): ?>
            <div>
                <dt>Photographies</dt>
                <dd>
                    <ul class="liste-credits">
<?php foreach ($creditsPhotos as $credit): ?>
                        <li><strong><?= e($credit['lieu']) ?></strong> — <?= e($credit['auteur']) ?> · <?= e($credit['licence']) ?> · <a href="<?= e($credit['source']) ?>" target="_blank" rel="noopener">Source ↗</a></li>
<?php endforeach; ?>
                    </ul>
                </dd>
            </div>
<?php endif; ?>
        </dl>
    </section>

    <section class="groupe-mentions">
        <h2>Données personnelles</h2>
        <p>Le traitement de vos données personnelles est décrit dans la rubrique « Données personnelles » des <a href="?route=cgu#donnees-personnelles">CGU</a>.</p>
    </section>

</div>
