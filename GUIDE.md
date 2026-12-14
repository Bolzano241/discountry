# Guide de l'équipe

Ce guide suffit pour travailler sur Discountry. Lis-le en entier une fois (15 minutes),
puis garde-le ouvert à côté de ton code.

---

## 1. Le principe en une phrase

Quand quelqu'un ouvre une page du site, **le contrôleur** va chercher les données auprès
du **modèle**, puis les donne à **la vue**, qui les affiche.

```
Navigateur : ?route=faq
     │
     ▼
public/index.php ──── lit app/routes.php : 'faq' => FaqController, méthode index()
     │
     ▼
FaqController::index()          le CONTRÔLEUR : le chef d'orchestre
     │  1. demande les questions →  FaqModel::lister()    le MODÈLE : parle à la base (SQL)
     │  2. les donne à la vue    →  views/faq/index.php   la VUE : affiche le HTML
     ▼
Page HTML (header + vue + footer)
```

C'est ça, le **MVC** : **M**odèle, **V**ue, **C**ontrôleur. Chacun son rôle, jamais
mélangés.

---

## 2. Où est quoi

```
discountry/
├── public/                  ← ce que le navigateur voit
│   ├── index.php            ← la porte d'entrée (on n'y touche pas)
│   ├── css/style.css        ← la charte graphique commune (on n'y touche pas)
│   ├── css/pages/           ← TON fichier CSS de page
│   ├── img/                 ← les images
│   └── js/app.js            ← le JavaScript
├── app/                     ← le code (invisible depuis le navigateur)
│   ├── routes.php           ← LA LISTE DE TOUTES LES PAGES : commence toujours par là
│   ├── controllers/         ← un contrôleur par fonctionnalité
│   ├── requests/            ← les règles de chaque formulaire
│   ├── models/              ← le SQL, une classe par table
│   ├── views/               ← le HTML, un dossier par fonctionnalité
│   │   └── layout/          ← header et footer communs (on n'y touche pas)
│   ├── config.php           ┐
│   ├── outils.php           │ le socle : géré par les devs,
│   ├── Controller.php       │ tu n'as pas besoin de le modifier
│   └── Request.php          ┘
└── sql/                     ← la base de données
```

**« Où est la page X ? »** → ouvre `app/routes.php`, cherche son adresse : la ligne te
donne le contrôleur et la méthode. La méthode te donne le nom de la vue.

---

## 3. Ce qui va où

| Je veux… | Je l'écris dans… | Jamais dans… |
|---|---|---|
| afficher du HTML | une **vue** (`app/views/`) | un contrôleur ou un modèle |
| lire ou écrire dans la base | un **modèle** (`app/models/`) | une vue ou un contrôleur |
| vérifier un formulaire | une **request** (`app/requests/`) | une vue |
| décider quoi faire et quoi afficher | un **contrôleur** (`app/controllers/`) | une vue |
| styler ma page | `public/css/pages/ma-page.css` | `style.css` |

---

## 4. Les 3 réflexes de sécurité

Ce sont les seules règles de sécurité que tu dois appliquer toi-même. Tout le reste
est géré par le socle.

**Réflexe 1 — `e()` sur toute donnée affichée** (dans les vues)
```php
<p><?= e($lieu['nom']) ?></p>          ✅
<p><?= $lieu['nom'] ?></p>             ❌ faille XSS
```
*Pourquoi :* si un membre écrit `<script>…</script>` dans un avis, `e()` le fait
s'afficher comme du texte au lieu de s'exécuter chez tous les visiteurs.

**Réflexe 2 — `exigerRole()` en première ligne de toute page réservée** (dans les contrôleurs)
```php
public function adminListe(): void
{
    $this->exigerRole('admin');                 // ou ('moderateur', 'admin')
    …
```
*Pourquoi :* cacher le bouton du menu ne suffit pas, n'importe qui peut taper l'adresse.

**Réflexe 3 — `champCsrf()` dans chaque formulaire** (dans les vues)
```php
<form method="post" action="?route=…">
    <?= champCsrf() ?>
    …
```
*Pourquoi :* sans ce code secret, un autre site pourrait envoyer le formulaire à la
place de l'utilisateur connecté. La vérification, elle, est automatique.

**Et une règle pour le SQL** (dans les modèles) : des requêtes préparées, toujours.
```php
$requete = db()->prepare('SELECT … WHERE id_lieu = :id');   ✅
$requete->execute(['id' => $id]);

db()->query("SELECT … WHERE id_lieu = $id");                  ❌ injection SQL
```

---

## 5. Recettes

L'exemple complet à copier, c'est **la FAQ** : `FaqController`, `FaqRequest`,
`FaqModel`, `views/faq/`. Ouvre-les à côté.

### Recette A — une page simple, sans base de données (HTML/CSS)

Les pages Accueil, Villes, Lieux, Contact, CGU et Mentions légales existent déjà, vides.

La répartition complète (qui fait quoi, dans quel ordre) est dans
**[docs/REPARTITION.md](docs/REPARTITION.md)**, et chaque tâche est une issue GitHub.

| Qui | Page | Fichier HTML | Fichier CSS | Adresse |
|---|---|---|---|---|
| Maëlle | Accueil | `app/views/accueil/index.php` | `public/css/pages/accueil.css` | `?route=accueil` |
| Timothy | Villes | `app/views/ville/index.php` | `public/css/pages/ville.css` | `?route=villes` |
| Olivier | Lieux | `app/views/lieu/index.php` | `public/css/pages/lieu.css` | `?route=lieux` |
| Patricia | Contact | `app/views/contact/index.php` | `public/css/pages/contact.css` | `?route=contact` |
| Patricia | CGU | `app/views/pages/cgu.php` | `public/css/pages/cgu.css` | `?route=cgu` |
| Patricia | Mentions légales | `app/views/pages/mentions_legales.php` | `public/css/pages/mentions_legales.css` | `?route=mentions-legales` |

Adresse complète : `http://localhost/discountry/public/?route=villes`. Ne double-clique
jamais sur le fichier : passe toujours par cette adresse.

Dans ta vue, écris **seulement le contenu de la page** : pas de `<html>`, `<head>`,
`<body>`, menu ou pied de page (le gabarit s'en charge).

```html
<h1>Les villes</h1>

<article class="carte-ville">
    <img src="img/lyon.jpg" alt="Lyon">
    <h2>Lyon</h2>
    <p>Capitale de la gastronomie, entre Rhône et Saône.</p>
</article>
```

Les images vont dans `public/img/` et s'écrivent `src="img/mon-image.jpg"`.

Dans ton CSS, utilise les variables de la charte au lieu de couleurs en dur :
`var(--couleur-marine)`, `--couleur-terracotta`, `--couleur-corail`, `--couleur-teal`,
`--couleur-creme`, `--couleur-blanc`, `--police-titres`, `--police-texte`, `--rayon-coins`.

### Recette B — afficher des données de la base (3 fichiers)

Exemple : la page Villes affiche les villes publiées.

**1. Le modèle** `app/models/VilleModel.php`
```php
class VilleModel
{
    public function listerPubliees(): array
    {
        return db()->query('SELECT id_ville, nom, description FROM ville WHERE publiee = TRUE ORDER BY nom')
                   ->fetchAll();
    }
}
```

**2. Le contrôleur** `app/controllers/VilleController.php`
```php
public function index(): void
{
    $villes = (new VilleModel())->listerPubliees();

    $this->afficher('ville/index', ['villes' => $villes], titre: 'Les villes', css: 'ville');
}
```
`['villes' => $villes]` crée la variable `$villes` dans la vue.

**3. La vue** `app/views/ville/index.php`
```php
<h1>Les villes</h1>

<?php foreach ($villes as $ville): ?>
    <article class="carte-ville">
        <h2><?= e($ville['nom']) ?></h2>
        <p><?= e($ville['description']) ?></p>
    </article>
<?php endforeach; ?>
```

### Recette C — un formulaire (4 fichiers)

Exemple : le formulaire de contact, enregistré dans la table `message_contact`.

**1. La route** dans `app/routes.php` (elle existe déjà ici) :
```php
'contact' => ['ContactController', 'index'],
```

**2. La request** `app/requests/ContactRequest.php` : les règles, une par ligne.
```php
class ContactRequest extends Request
{
    protected function regles(): void
    {
        $this->obligatoire('nom', 'Indiquez votre nom.');
        $this->longueurMax('nom', 100);

        $this->obligatoire('email', 'Indiquez votre e-mail.');
        $this->email('email');

        $this->obligatoire('sujet', 'Indiquez un sujet.');
        $this->longueurMax('sujet', 150);

        $this->obligatoire('message', 'Écrivez votre message.');
    }
}
```
Règles disponibles : `obligatoire`, `longueurMax`, `longueurMin`, `email`, `entier`,
`dansListe`, `identique`.

**3. Le modèle** `app/models/ContactModel.php` : l'`INSERT`, en requête préparée.
```php
class ContactModel
{
    public function ajouter(array $message): void
    {
        $requete = db()->prepare(
            'INSERT INTO message_contact (nom, email, sujet, message)
             VALUES (:nom, :email, :sujet, :message)'
        );
        $requete->execute([
            'nom'     => $message['nom'],
            'email'   => $message['email'],
            'sujet'   => $message['sujet'],
            'message' => $message['message'],
        ]);
    }
}
```

**4. Le contrôleur** : toujours le même schéma en 3 temps.
```php
public function index(): void
{
    $request = new ContactRequest();          // envoyé ? → jeton vérifié + règles appliquées

    if ($request->valide()) {                 // envoyé ET sans erreur
        (new ContactModel())->ajouter($request->donnees());
        $this->rediriger('contact', 'Message envoyé, merci !');
    }

    // sinon : premier affichage, ou erreurs à montrer
    $this->afficher('contact/index', ['request' => $request], titre: 'Contact', css: 'contact');
}
```

**5. La vue** : pour chaque champ, la valeur avec `ancien()` et l'erreur avec `erreur()`.
```php
<form method="post" action="?route=contact" class="formulaire">
    <?= champCsrf() ?>

    <div class="champ">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" value="<?= e($request->ancien('nom')) ?>">
        <?php if ($request->erreur('nom')): ?>
            <p class="erreur-champ"><?= e($request->erreur('nom')) ?></p>
        <?php endif; ?>
    </div>

    <!-- … même chose pour email, sujet, message … -->

    <button type="submit" class="bouton">Envoyer</button>
</form>
```
`ancien('nom')` remet ce que le visiteur avait tapé : en cas d'erreur, il ne perd rien.

### Recette D — une page réservée (backoffice)

Comme les recettes B ou C, avec **`$this->exigerRole('admin');` en première ligne** de
chaque méthode, et une adresse qui commence par `admin/` dans `routes.php`.
Exemple complet : `FaqController::adminListe()`, `adminAjouter()`, `adminModifier()`,
`adminSupprimer()`.

---

## 6. Conventions de nommage

| Quoi | Règle | Exemple |
|---|---|---|
| Classe et son fichier | PascalCase, **nom de fichier = nom de classe, majuscules comprises** | `VilleModel` → `VilleModel.php` |
| Contrôleur / modèle / request | au singulier + suffixe | `VilleController`, `VilleModel`, `VilleRequest` |
| Méthodes et variables PHP | camelCase | `adminAjouter()`, `$villesPubliees` |
| Vues et dossiers de vues | snake_case, dossier au singulier | `views/ville/index.php`, `views/faq/admin_liste.php` |
| Adresses (routes) | kebab-case, `admin/…` pour le backoffice | `mentions-legales`, `admin/faq/ajouter` |
| Tables et colonnes SQL | snake_case, exactement comme dans `discountry.sql` | `id_ville`, `date_inscription` |

---

## 7. Tester

- **Le backoffice** : http://localhost/discountry/public/?route=dev/connexion-admin
  te connecte avec le premier compte admin de la base (en local uniquement). Il faut
  qu'un compte admin existe dans la table `utilisateur`.
- **Un formulaire** : teste toujours 3 cas. (1) tout bon, (2) champs vides, (3) valeurs
  trop longues. En cas d'erreur, ce que tu as tapé doit rester affiché.
- **Une page réservée** : ouvre-la sans être connecté. Tu dois être renvoyé.
- **Mobile** : outils du navigateur (F12) → mode téléphone.
- **Une erreur PHP s'affiche ?** Lis la première ligne : elle donne le fichier et le
  numéro de ligne.

---

## 8. La recette Git

Depuis `C:\xampp\htdocs\discountry`, dans un terminal :

```
git checkout main
git pull
git checkout -b ma-page-villes
   … tu codes, tu testes …
git add app/views/ville/index.php public/css/pages/ville.css
git commit -m "Page Villes : liste des villes en cartes"
git push -u origin ma-page-villes
```

Puis ouvre une pull request vers `main` sur GitHub et remplis la checklist. **Jamais de
commit direct sur `main`.** Un dev relit ta PR, et tu lui expliques ton code à voix
haute : c'est l'entraînement pour l'oral.

---

## 9. IA

L'IA est autorisée si tu as d'abord cherché **15 minutes seul**, et si tu sais
**expliquer chaque ligne** à l'oral. Note chaque prompt important dans
`prompts/ton-prenom.txt`, une ligne datée :

```
2026-12-05 : Demande a l'IA comment faire une grille de cartes en CSS (flexbox).
```
