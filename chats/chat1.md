# Site web design missal

_Started 2026-07-30 12:22 UTC_

---

## User

Je veux un site web pour mon entreprise de design missal. Le logo est sur limage que jai fourni. Je veux le meme site que https://mont-fort.com/. On a trois grande sections on fait de l’architecture, création d’applications mobiles, du design industriel, et du web design. Et pour les autres services, on fait des videos, Utilise higgsfield pour générer les videos en fond. Une video pour chaque sections avec l’effet du scroll pour animer les video. Je veux la meme typographie.

## Assistant

_[tool: list_files]_

Trois points avant de démarrer :

- **Le logo n'est pas arrivé** — l'image n'est pas dans le projet, peux-tu la redéposer ?
- **Je ne peux pas générer de vidéos** (Higgsfield ou autre). Je vais poser des emplacements vidéo propres, avec l'animation au scroll déjà câblée — tu déposeras tes fichiers dedans.
- **Je ne recopierai pas mont-fort.com à l'identique**, mais je peux m'en inspirer : plein écran, typo grande et fine, transitions au scroll, et créer quelque chose qui t'appartient.

_[tool: questions_v2]_

## User

Questions answered:
- logo: uploads/logo-1785414228721.png
- nom: Missal studio
- langue: Bilingue FR/EN
- sections: 3 sections : Architecture / Digital (apps + web) / Design industriel
- pages: Accueil seul (one-page scroll), Page projet / étude de cas, À propos / équipe, Contact
- projets: Quelques-uns seulement
- ton: Sobre et minimal, très peu de mots
- scroll: Vidéo qui se révèle / zoome au scroll, Scroll horizontal pour les projets
- contact: Services@missalpro.com, +221775447082, dakar, YouTube et x
- cta: Montrer le portfolio / crédibilité
- variations: Oui, 2-3 variantes de la page d'accueil

## Assistant

_[tool: view_image]_

Logo reçu — bleu pétrole + noir. Je pars là-dessus.

_[tool: dc_write]_

_[tool: dc_js_str_replace]_

_[tool: dc_html_str_replace]_

_[tool: ready_for_verification]_

Site en ligne dans l'aperçu : accueil one-page (hero + 3 expertises en scroll-scale + projets en défilement horizontal + autres services), page projet, studio et contact, avec bascule FR/EN dans le header.

À savoir :
- **Vidéos** : trois emplacements marqués (hero, architecture, digital, industriel) — l'animation de scroll est déjà câblée dessus. Dépose tes fichiers et je les branche.
- Les projets, portraits et chiffres sont des placeholders — envoie tes vrais contenus quand tu veux.
- Tu voulais 2-3 variantes de l'accueil : dis-moi si je pars sur des directions plus typographiques ou plus grille/éditorial, et je les ajoute.

## User

Found issues — fixing…

## Assistant

_[tool: dc_js_str_replace]_

_[tool: dc_html_str_replace]_

_[tool: dc_html_str_replace]_

_[tool: ready_for_verification]_

Header corrigé : il reste sombre partout et ne s'inverse que sur la section claire « Autres services ». Gouttière du carrousel projets rétablie.

## User

- Je préfère que le site reste en mode clair plutôt que le sombre.

- dans la section « aussi » les éléments video , identité de marque, et photographie doivent etre cliquable dans un accordéon et montrer un texte descriptif pour chacun.
- je veux des animations pour le reveal des  éléments dans projet récents, des accordéons, animation simple en fade in et mouvement

## Assistant

Je passe tout en clair, avec accordéon et reveals.

_[tool: dc_write]_

_[tool: ready_for_verification]_

Trois changements :

- **Mode clair** partout (fond ivoire, texte noir). Les sections vidéo gardent un voile sombre pour que le texte reste lisible sur l'image ; le header s'inverse automatiquement selon la section.
- **Accordéon** sur Vidéo & motion, Identité de marque et Photographie — un seul ouvert à la fois, avec descriptif FR/EN.
- **Reveals** en fade + montée sur les cartes projets (décalées une à une), les accordéons, l'approche, la page projet et les portraits.

## User

Check didn’t complete

## Assistant

_[tool: show_html]_

_[tool: ready_for_verification]_

La vérification a échoué côté service, je l'ai relancée. Rien de changé dans le fichier entre-temps.

## User

Check didn’t complete

## Assistant

## Assistant

_[tool: show_html]_

_[tool: multi_screenshot]_

_[tool: eval_js]_

_[tool: eval_js]_

Vérifié à la main : mode clair, accordéon, reveals décalés et scroll des vidéos fonctionnent. Le service de contrôle automatique était indisponible, mais rien n'est cassé.

## User

L’animation des videos des sections commencent un peu tard et fini quand le scroll a dépassé la video. L’animation de la video doit commencer des que la video est sur l’écran visible.

## Assistant

_[tool: dc_js_str_replace]_

_[tool: ready_for_verification]_

L'agrandissement démarre dès que la section entre dans l'écran et se termine quand elle se cale en plein cadre ; elle se rétracte ensuite à la sortie plutôt que de rester figée.

## User

Dans la page contact, ajouter un formulaire pour envoyer un mail à l’équipe, avec un choix pour le champ objet qui sont devis , collaboration ou autre, quand il fait autre un champ s’affiche pour taper l’objet. Mettre les gestion d’erreur et de confirmation d’envoi.

## Assistant

_[tool: dc_html_str_replace]_

_[tool: dc_js_str_replace]_

_[tool: dc_js_str_replace]_

_[tool: ready_for_verification]_

Formulaire ajouté sur la page Contact : nom, email, objet (Devis / Collaboration / Autre — le champ libre s'ouvre en glissant quand « Autre » est choisi), message. Erreurs affichées champ par champ en rouge, puis état « Envoi… » → « Envoyé — réponse sous 48 h » et remise à zéro. Les messages d'erreur suivent la langue FR/EN.

Note : l'envoi ouvre le client mail de l'utilisateur avec l'objet et le corps pré-remplis — pour un envoi direct sans client mail, il faudra un service côté serveur.

## User

- Tu as dis Les projets, portraits et chiffres sont des placeholders. Peux tu mettre pour moi des infos fictifs pour le moment 
- dans les sections comme architecture, les éléments « plan-masse », « concours » etc doivent etre des boutons cliquables et qui affiche une image ou video a la place de la video de la section.

## Assistant

_[tool: read_file]_

Je transforme les chips en boutons média et remplis les contenus fictifs.

_[tool: run_script]_

_[tool: grep]_

Structure en place. J'ajoute la logique de bascule et les contenus fictifs.

_[tool: dc_js_str_replace]_

_[tool: dc_js_str_replace]_

_[tool: dc_html_str_replace]_

_[tool: dc_html_str_replace]_

_[tool: ready_for_verification]_

Deux ajouts :

- **Chips cliquables** dans les trois sections. Chaque bouton remplace la vidéo de fond par son média (fondu de 420 ms), s'affiche en actif en blanc, et un second clic revient à la vidéo. Chaque bouton porte déjà sa légende fictive (« plan-masse — villa ngor », « écrans — teranga pay, ios », « mobilier — assise sahel, rotin tressé »…) — tu remplaces le calque par ton image ou ta vidéo.
- **Contenus fictifs** : bande de chiffres sur la page Studio (2019 / 41 projets / 9 personnes / 4 pays), et fiche projet complétée (client M. et Mme Fall, site Ngor, 320 m², livré).

## User

Found issues — fixing…

## Assistant

_[tool: run_script]_

_[tool: eval_js]_

_[tool: show_html]_

_[tool: eval_js]_

_[tool: eval_js]_

_[tool: ready_for_verification]_

Corrigé : `overflow-x: clip` sur le conteneur au lieu de `hidden`, ce qui rétablit le pin des sections — vérifié, la sticky se cale à 0 et l'échelle passe bien de 0,62 à 1 pendant l'épinglage. La légende du média swappé passe au-dessus du voile sombre, sur fond ivoire, pour rester lisible.

## User

Found issues — fixing…

## Assistant

_[tool: run_script]_

_[tool: ready_for_verification]_

Le calque média repasse sous le voile sombre et sa légende est en bleu clair, comme les autres légendes vidéo. Le titre, le texte et les boutons restent lisibles quand un média est actif.

## User

Found issues — fixing…

## Assistant

Root cause : les puits média sont beiges clairs alors que tout ce qui se superpose (titre blanc, texte, chips, légendes) est calibré pour un fond vidéo sombre. Je fonce les puits, une seule fois, partout.

_[tool: run_script]_

_[tool: show_html]_

_[tool: eval_js]_

_[tool: ready_for_verification]_

Puits média assombris (hero, les trois sections et les douze médias des chips), légendes et bouton play en bleu clair. Le fond de page reste ivoire — seules les fenêtres vidéo, qui portent du texte blanc, sont sombres.

## User

Après la section projet récent ajouter une section nos partenaires. Jai fourni les logos.

## Assistant

_[tool: image_metadata]_

_[tool: image_metadata]_

_[tool: image_metadata]_

_[tool: dc_html_str_replace]_

_[tool: dc_html_str_replace]_

_[tool: ready_for_verification]_

Section « Nos partenaires » ajoutée après Projets récents : Les Villas Blanches, Sheznou, BudgIT Sénégal, chacun sur une plaque blanche avec sa spécialité en légende, reveals compris. La section « Aussi » passe en 04.

## User

Ajouter une section pour des . La premiere image monter le style de card que je veux pour les éléments. Utiliser les deux autres images pour remplir les card. Le premier cest steve jobs avec sa citation « ceux qui sont assez fous pour croire qu’ils peuvent changer le monde, sont les seuls qui y préviennent ».
L’autre est jony ive avec sa citation « best ideas Côme from quitest voices »

## User

Ajouter une section pour des . La premiere image monter le style de card que je veux pour les éléments. Utiliser les deux autres images pour remplir les card. Le premier cest steve jobs avec sa citation « ceux qui sont assez fous pour croire qu’ils peuvent changer le monde, sont les seuls qui y préviennent ».
L’autre est jony ive avec sa citation « best ideas Côme from quitest voices »

## User

Found issues — fixing…

## Assistant

_[tool: run_script]_

_[tool: show_html]_

_[tool: eval_js]_

_[tool: ready_for_verification]_

Cause : la taille intrinsèque des logos remontait dans la largeur min-content des plaques et faisait déborder les colonnes de grille. Les logos passent en positionnement absolu avec `min-width: 0` sur les plaques et les items. Vérifié : `scrollWidth = clientWidth = 482`, les trois plaques font 231 px et aucune ne dépasse la grille.

## User

- Changer les cardés des projets récents et mettre le meme style que les card dans inspirations mais sans coins arrondis.
- changer la police des gros  titres comme digital ou projets récent avec une police plus droite comme la police dans les chips cliquable

## Assistant

_[tool: grep]_

_[tool: read_file]_

_[tool: run_script]_

_[tool: ready_for_verification]_

Cartes projets refaites au style Inspirations — cadre ivoire, image plein cadre avec dégradé bas, nom et métadonnées par-dessus, angles droits. Les gros titres (Missal Studio, Architecture, Digital, Design industriel, Projets récents, Inspirations, Partenaires, Villa Ngor, Parlez-nous du projet) passent en JetBrains Mono, poids 300, comme les chips.

## User

- Dans les cards inspiration mettre une ligne  sous le nom de l’auteur qui sépare de la citation
- enlever les contour blanc des cards
- dans la section 5, mettre le style des card de projet récents pour toute la section, mais en horizontal, avec en fond une image qui change en fonction de l’élément de l’accordéon cliqué. Limage du cote droit. 
- apres la section 5, mettre une section « créons ensemble » avec un bouton nous contacter.

## Assistant

_[tool: read_file]_

_[tool: run_script]_

Maintenant la section 5 en carte horizontale et le bloc final.

_[tool: run_script]_

_[tool: dc_js_str_replace]_

_[tool: ready_for_verification]_

Quatre changements :

- Filet clair sous le nom, entre l'auteur et sa citation, dans les deux cartes Inspirations.
- Cadres clairs retirés des cartes projets et inspirations — image plein bord, ombre conservée.
- Section 05 « Autres services » devenue une carte horizontale : accordéon à gauche, puits image à droite qui change à chaque élément ouvert (fondu 420 ms) avec sa légende.
- Section « Créons ensemble » ajoutée après, avec bouton « Nous contacter » qui ouvre la page Contact.

## User

Found issues — fixing…

## Assistant

_[tool: dc_js_str_replace]_

_[tool: show_html]_

_[tool: get_webview_logs]_

_[tool: eval_js]_

_[tool: ready_for_verification]_

La fin de `toggleAcc` avait été tronquée, ce qui cassait toute la logique. Restaurée et vérifiée : aucune erreur console, l'accordéon ouvre son panneau et échange bien l'image de droite avec sa légende.

## User

- pour le font des gros titres jai trouve Saira Semi Condensed dans Google font peux tu le mettre?

## Assistant

_[tool: run_script]_

_[tool: ready_for_verification]_

Saira Semi Condensed chargée et appliquée aux onze gros titres (Missal Studio, Architecture, Digital, Design industriel, Projets récents, Inspirations, Partenaires, Autres services, Créons ensemble, Villa Ngor, Studio, Contact) ainsi qu'aux titres des lignes d'accordéon. Les petites étiquettes restent en JetBrains Mono.

## User

Found issues — fixing…

## Assistant

_[tool: dc_html_str_replace]_

_[tool: show_html]_

_[tool: eval_js]_

La feuille Google Fonts était encodée en entités, mon remplacement n'avait pas pris. Corrigé : la face Saira Semi Condensed 400 est chargée et les titres mesurent 548 px contre 595 px en repli — la condensation est bien visible.

## User

- dans les cards le dégradé doit être remplacer a un effet blur
- pour la section 5, cest toute la section qui doit être stylisée. L’image se trouve en fond a gauche et le titre « atres Service » et tous les éléments au dessus a droite. En conservant le style des card avec blur

## Assistant

_[tool: run_script]_

_[tool: grep]_

_[tool: ready_for_verification]_

Deux changements :

- Les six cartes (projets + inspirations) troquent le dégradé contre un bandeau en verre dépoli : `blur(20px)` sur fond sombre translucide, filet clair en haut.
- Section 05 entièrement stylisée en carte : l'image occupe tout le fond, visible à gauche avec sa légende, et le titre « Autres services » plus l'accordéon sont dans un panneau flouté à droite, texte clair. L'image change toujours selon l'élément ouvert.

## User

Found issues — fixing…

## User

Found issues — fixing…

## User

Found issues — fixing…

## Assistant

_[tool: run_script]_

_[tool: grep]_

_[tool: run_script]_

_[tool: ready_for_verification]_

Cause : le voile flouté à 0,3 ne compensait pas des puits beiges clairs. Les quatre puits des cartes projets (et ceux de la fiche projet / portraits) passent en famille sombre, le voile des sept panneaux flous monte à 0,58, et les légendes placeholder passent en bleu clair.

## User

L’effet blur dans les card doivent étre en dégradé. L’effet doit aller du flou au pas de flou

## Assistant

_[tool: run_script]_

_[tool: ready_for_verification]_

Flou progressif sur les six cartes : trois couches superposées (3 px, 10 px, 26 px) masquées par des dégradés décalés, plus un voile sombre dégradé. Le bas de la carte est franchement flou, l'effet s'estompe jusqu'à disparaître à mi-hauteur — plus de bord net.

## User

- Parfait. Le meme dégradé de flou doit etre sur la section 5 sur le cote droit.
- changer les card de l’équipe dans studio et mètre le meme style que les citations.
- quand on fait retour sur une page on doit retourner automatiquement au niveau qu’on était avec le scroll

## Assistant

_[tool: grep]_

_[tool: run_script]_

Reste la restauration du scroll entre les pages.

_[tool: dc_js_str_replace]_

_[tool: dc_js_str_replace]_

_[tool: dc_js_str_replace]_

_[tool: show_html]_

_[tool: eval_js]_

_[tool: dc_js_str_replace]_

_[tool: eval_js]_

_[tool: eval_js]_

_[tool: dc_js_str_replace]_

_[tool: eval_js]_

_[tool: dc_js_str_replace]_

_[tool: eval_js]_

_[tool: eval_js]_

_[tool: eval_js]_

_[tool: ready_for_verification]_

Trois changements :

- Section 05 : le panneau de droite passe au même flou dégradé, mais horizontal — net à gauche sur l'image, franchement flou à droite sous le texte.
- Cartes équipe (Studio) reprises au style des citations : portrait 3/4 plein cadre, flou progressif, nom, filet, rôle.
- Retour de page : la position de défilement est mémorisée par écran et restaurée au retour (vérifié : départ à 5084, retour à 5084, et une nouvelle page s'ouvre bien en haut).

## User

- enlever la couleur ivoire qui ne va pas avec les couleur de base du logo.
- mettre un titre « nous écrire » avec la description « vous recevrez une reponse dans 5mn » pour le formulaire de contact. Et styliser le formulaire avec un fond pour les champ 
- sur les card des membres de l’équipe mettre le mail de la personne constitué du nom de l’employé suivi de @missalpro.com.
- styliser le

## Assistant

## Assistant

## Assistant

## Assistant

## Assistant

## Assistant

## Assistant

## User

- enlever la couleur ivoire qui ne va pas avec les couleur de base du logo.
- mettre un titre « nous écrire » avec la description « vous recevrez une reponse dans 5mn » pour le formulaire de contact. Et styliser le formulaire avec un fond pour les champ 
- sur les card des membres de l’équipe mettre le mail de la personne constitué du nom de l’employé suivi de @missalpro.com.

## Assistant

## Assistant

## Assistant

## Assistant

## Assistant

_[tool: run_script]_

_[tool: dc_js_str_replace]_

_[tool: run_script]_

_[tool: dc_js_str_replace]_

_[tool: dc_js_str_replace]_

_[tool: ready_for_verification]_

Trois changements :

- **Palette** : l'ivoire chaud remplacé par un neutre froid (#eef1f2, bandes #dfe5e7) qui s'accorde au bleu pétrole du logo.
- **Formulaire** : titre « Nous écrire » en Saira avec la mention « Vous recevrez une réponse dans 5 mn », et champs sur fond gris léger avec bordure fine qui passe au bleu pétrole au focus (rouge en erreur).
- **Cartes équipe** : email sous chaque nom — amadou.sy@missalpro.com, fatou.diop@, ibrahima.ndiaye@, aissatou.ba@ — cliquable.

Ton troisième point était coupé (« styliser le… ») — dis-moi ce qu'il visait.

## User

- dans les cards studios, pour les nom et prénom, mettre les prénom en police fin et le nom en bold,
Descendre le mail en dessous de la fonction de l’employé 
- dans les cards inspiration, mettre la citation au dessus du nom de l’auteur, mettre le prénom en police fine et le nom en bold

## Assistant

_[tool: grep]_

_[tool: grep]_

_[tool: read_file]_

_[tool: run_script]_

_[tool: ready_for_verification]_

Cartes équipe : prénom en fin, nom en gras, puis filet, fonction, et l'email descendu en dernier. Cartes inspiration : citation en haut, filet, puis l'auteur avec le même contraste de graisses.

## User

Found issues — fixing…

## Assistant

_[tool: dc_html_str_replace]_

_[tool: ready_for_verification]_

Archivo charge maintenant les graisses 600 et 700 — les noms de famille utilisent une vraie face gras au lieu du faux gras synthétisé.

## User

- dans les cards inspiration mettre le rôle de l’auteur, pour steve jobs « fondateur apple » pour jony ive « ex chef Apple design »
- pour les cards employé, mettre un bouton contacter sur les card. Au click on affiche un modal avec un formulaire pour envoi de mail a cet employé. Même formulaire que dans contact. En haut du formulaire limage de l’employé en forme cercle

## Assistant

_[tool: read_file]_

_[tool: run_script]_

_[tool: dc_html_str_replace]_

_[tool: dc_js_str_replace]_

_[tool: dc_js_str_replace]_

_[tool: ready_for_verification]_

Rôles ajoutés sous les auteurs (Fondateur Apple / Ex chef Apple design). Chaque carte équipe porte un bouton « Contacter » qui ouvre un modal : portrait en cercle avec nom, fonction et adresse en tête, puis le même formulaire que Contact — objet Devis / Collaboration / Autre avec champ libre, erreurs par champ, « Envoi… » puis « Envoyé — réponse dans 5 mn », fermeture au clic hors carte, sur la croix ou avec Échap.

## User

Found issues — fixing…

## Assistant

_[tool: run_script]_

_[tool: ready_for_verification]_

Email restauré sous la fonction sur les quatre cartes, avec le bouton « Contacter » placé en dessous.

## User

- lettres des icône sur les les chiffres dans studio
- placer les boutons contacter des cards employé a droite

## Assistant

_[tool: run_script]_

_[tool: ready_for_verification]_

Boutons « Contacter » alignés à droite sur les quatre cartes.

Ton premier point, je ne l'ai pas compris — pour les chiffres du Studio (2019 / 41 / 9 / 4), tu veux quoi : des icônes à côté de chaque chiffre, ou les libellés écrits autrement ?

## User

Oui des icône a cote de chaque chiffre et une ligne vertical avant le chiffre et la description

## Assistant

_[tool: read_file]_

_[tool: run_script]_

_[tool: read_file]_

Structure correcte.

_[tool: ready_for_verification]_

Chaque chiffre du Studio a maintenant un filet vertical à sa gauche et une petite icône bleu pétrole devant : calendrier pour 2019, bâtiment pour 41 projets, silhouettes pour 9 personnes, globe pour 4 pays.

## User

- dans les cards employés, mettre la fonction de la personne en haut sur la carte.
- pour les icône et les chiffres, placer l’icône en premier puis la ligne puis les chiffres et la description
-je mis en attache l’Image pour le fondateur de missal son nom badara diaw.

## Assistant

_[tool: read_file]_

_[tool: run_script]_

_[tool: copy_files]_

_[tool: read_file]_

_[tool: run_script]_

_[tool: grep]_

_[tool: run_script]_

_[tool: dc_js_str_replace]_

_[tool: ready_for_verification]_

Trois changements :

- Fonction affichée en haut de chaque carte employé, retirée du bas.
- Stats du Studio réordonnées : icône, filet vertical, puis chiffre et libellé.
- Le fondateur devient Badara Diaw avec sa photo sur la carte et dans le modal (badara.diaw@missalpro.com).

## User

Found issues — fixing…

## Assistant

_[tool: read_file]_

_[tool: run_script]_

_[tool: run_script]_

_[tool: run_script]_

_[tool: run_script]_

_[tool: ready_for_verification]_

Corrigé : les quatre badges de fonction sortis du helmet et posés en haut de leur carte, la photo de Badara Diaw sur la carte du fondateur uniquement (les trois autres gardent leur placeholder), et le nom renommé partout — carte, email et modal concordent.

## User

Found issues — fixing…

## Assistant

_[tool: run_script]_

_[tool: ready_for_verification]_

Photo remise sur la carte du fondateur (première), placeholder restauré sur celle d'Aïssatou Bâ.

## User

Found issues — fixing…

## Assistant

Cause : le bandeau de fonction est du texte clair posé sans voile sur le haut de la carte, or la photo y est très lumineuse — 1,9:1 de contraste. Je pose le voile symétrique de celui du bas sur les quatre cartes.

_[tool: run_script]_

_[tool: ready_for_verification]_

Voile dégradé sombre ajouté derrière le bandeau de fonction sur les quatre cartes, en miroir de celui du bas.

## User

J’ai change le police sur les cartes citation, employé, et projets. Reprend le meme style pour chaque type de carte et le copier sur les autres de la meme section

## Assistant

_[tool: grep]_

_[tool: run_script]_

_[tool: run_script]_

_[tool: ready_for_verification]_

Styles propagés : les trois autres cartes projets prennent le traitement de Villa Ngor (22 px, interlettrage 0.2em, majuscules), Jony Ive celui de Steve Jobs, et les trois autres membres celui de Badara Diaw (18 px, 2 px d'interlettrage, majuscules).

## User

Mets du radius Les cards dans studio

## Assistant

_[tool: run_script]_

_[tool: write_file]_

_[tool: ready_for_verification]_

Rayon de 18 px sur les quatre cartes de l'équipe (portrait et ombre). J'ai aussi noté l'association du dépôt badoodi/Missal dans `github.md` — rien n'a été importé, le site reste celui du projet.

## User

- Sur les card studio mettre le bouton contacter en haut a droite et changer le libelle avec une flèche vers la droite]
- sur les chiffres enlever les lignes verticales et les placer entre les éléments

## Assistant

_[tool: run_script]_

_[tool: ready_for_verification]_

Bouton « Contacter → » déplacé en haut à droite de chaque carte, à côté de la fonction. Les filets verticaux ne sont plus devant chaque chiffre mais entre les quatre blocs de stats.

## User

- sur les cards studios, sur le bouton contacter enlever le mot contacter et laisser la flèche.

## Assistant

_[tool: run_script]_

_[tool: ready_for_verification]_

Le bouton ne montre plus que la flèche, avec « Contacter » gardé en libellé accessible.

