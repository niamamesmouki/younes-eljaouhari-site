# Site Younes El Jaouhari : guide d'installation et d'utilisation

Site WordPress bilingue (FR/EN) avec back-office complet et CRM intégré.
Conception : PERSONA.

---

## 1. Contenu du livrable

| Fichier | Rôle |
|---|---|
| `younes-eljaouhari.zip` | Thème sur mesure : design, en-tête, pied de page avec « Made with Love by PERSONA », gabarits de pages |
| `yej-core.zip` | Extension métier. Elle gère les offres, les ressources (lead magnets), le parcours, les réalisations, le CRM, les emails automatiques, les formulaires, les statistiques, le SEO, les cookies, la sécurité, la duplication, les blocs et l'installateur de contenu. |
| `apercu-site-et-back-office.pdf` | Captures du site (ordinateur et mobile) et du back-office, prises sur l'installation de test |

Le thème et l'extension sont séparés. Les données (contacts, offres, ressources) ne dépendent donc pas du design.

---

## 2. Installation (environ 15 minutes)

**Prérequis.** WordPress 6.5 ou plus, PHP 7.4 ou plus (8.2+ recommandé), HTTPS actif.

1. **Installer Polylang.** Allez dans *Extensions › Ajouter*, cherchez « Polylang » (gratuit) puis installez-le et activez-le. Il gère le bilingue FR/EN.
2. **Installer l'extension du site.** Allez dans *Extensions › Ajouter › Téléverser*, choisissez `yej-core.zip`, puis installez et activez.
3. **Installer le thème.** Allez dans *Apparence › Thèmes › Ajouter › Téléverser*, choisissez `younes-eljaouhari.zip`, puis installez et activez.
4. **Installer le contenu.** Allez dans *Réglages du site › Installation du contenu* et cliquez sur **Installer le contenu**. En une fois, cela :
   - crée les langues Français (par défaut) et English, avec des adresses en `/fr/…` et `/en/…` ;
   - crée les 11 pages dans chaque langue (Accueil, À propos, Expertise & Offres, Méthode EPANWE, Articles, Ressources, Contact, mentions légales, confidentialité, cookies, gestion du consentement), liées entre elles ;
   - crée les menus (principal, pied de page, informations légales) dans chaque langue ;
   - crée les 4 offres, le guide gratuit avec son PDF (FR et EN), les 9 étapes du parcours, les réalisations, les 7 catégories et 3 articles d'exemple ;
   - règle la page d'accueil, la page des articles, les permaliens `/articles/nom-de-l-article/` et le fuseau horaire Casablanca.
5. **Compléter les réglages.** Allez dans *Réglages du site › Paramètres généraux* (voir section 4) : email de réception des demandes, téléphone, réseaux sociaux, vraie photo, etc.
6. **Configurer l'envoi d'emails.** C'est indispensable pour les guides. Voir la section 6.

Relancer l'installation ne recrée que ce qui a été supprimé. La case « Rétablir le texte d'origine » remet les pages principales dans leur état initial.

### Extensions recommandées (gratuites)
- **WP Mail SMTP** ou le SMTP intégré (section 6) : assure la délivrabilité des emails.
- **Two Factor** : double authentification pour les comptes administrateurs.
- **UpdraftPlus** : sauvegardes automatiques (quotidiennes, conservées hors serveur).

---

## 3. Gérer les pages et les contenus

### Modifier une page
Allez dans *Pages*, ouvrez la page puis modifiez directement dans l'éditeur visuel. Chaque section est un bloc : titres, textes, boutons, images, vidéos, colonnes, citations, FAQ.
- **Changer une image** : cliquez sur l'image puis sur *Remplacer*.
- **Ajouter une vidéo** : ajoutez un bloc *YouTube* ou *Vidéo* et collez le lien.
- **Ajouter une section** : bouton **+**, onglet *Compositions*, catégorie **Younes El Jaouhari**. 16 sections prêtes à l'emploi sont disponibles : bandeau, texte et image, cartes, offres, citation, chiffres clés, chronologie, réalisations, vidéo, témoignages, appel à l'action, FAQ, étapes, ressource, formulaire…
- **Déplacer ou supprimer une section** : utilisez les flèches ou le menu « ⋮ » du bloc.
- **Blocs dynamiques** (catégorie *Younes El Jaouhari*) : ils affichent automatiquement les offres, articles, parcours, réalisations, ressources, formulaires, coordonnées et réseaux sociaux. Il suffit de modifier la donnée une fois pour qu'elle se mette à jour partout.

### Version anglaise
Dans la colonne de droite, la boîte *Langues* permet de passer d'une version à l'autre. Une page FR modifiée après sa traduction est signalée « Traduction à vérifier » dans la liste des pages.

### Dupliquer une page, une offre, une ressource ou un article
Dans la liste, survolez l'élément et cliquez sur **Dupliquer**. Vous pouvez aussi utiliser le bouton *Dupliquer* dans l'éditeur. La copie est créée **en brouillon** et garde la même langue. Elle copie le contenu, les images, les champs et les catégories. Pensez à revoir le titre, l'adresse et le SEO avant de publier.

### Articles
Allez dans *Articles › Ajouter*. Renseignez le titre, le contenu, l'extrait, l'image mise en avant et la catégorie. Les articles s'affichent automatiquement sur l'accueil et sur la page Articles, avec un filtre par catégorie, le temps de lecture et des boutons de partage.

### Offres, parcours et réalisations
- **Offres** : sur-titre, icône, public cible, objectif, composantes (une par ligne), format, livrable, texte et lien du bouton. La case « Afficher dans les Solutions de l'accueil » choisit les offres visibles sur l'accueil. Sans lien, le bouton mène vers le formulaire de contact avec l'offre pré-remplie.
- **Parcours (chronologie)** : une étape correspond à une fiche (période, organisation, catégorie, logo). L'ordre se règle avec le champ *Ordre*.
- **Réalisations & références** : chiffre clé, logo autorisé, choix des pages où les afficher. Une fiche en brouillon n'est pas visible. C'est le cas de l'étude de cas Zenata, en attente de validation.

---

## 4. Réglages du site (sans code)

Allez dans *Réglages du site › Paramètres généraux*. Chaque texte existe en FR et en EN.
- **Identité** : nom, titre professionnel, signatures, biographie courte, logo, photo principale.
- **Coordonnées & réseaux** : email public, téléphone, localisation, LinkedIn, Instagram, Facebook, YouTube, X. Une icône n'apparaît que si son lien est renseigné. L'adresse qui reçoit les nouvelles demandes se règle dans *CRM & Contacts › Emails automatiques*.
- **Communication** : bouton principal de l'en-tête, bandeau de fin de page, ressource mise en avant sur l'accueil, textes du pied de page. Le copyright « © Younes EL JAOUHARI - Tous droits réservés. Made with Love by PERSONA » est déjà en place, avec PERSONA en lien vers scorepersona.com/about.
- **Apparence** : couleurs de la charte (bleu nuit, ivoire, beige, vert-bleu, vert fluo, texte), polices, arrondis, animations.
- **Formulaires** : objets de demande, messages de confirmation, mentions de confidentialité, libellé de consentement marketing.
- **SEO, statistiques & cookies** : titre et description par défaut, image de partage, Google Analytics 4, Google Tag Manager, Meta Pixel, textes du bandeau cookies, redirections 301.

---

## 5. Ressources et lead magnets

Allez dans *Ressources & Lead Magnets*. Chaque ressource génère sa propre page de téléchargement, avec présentation, bénéfices, auteur et formulaire.

**Créer un nouveau guide** : dupliquez le guide existant, puis :
1. remplacez le titre, le sous-titre, les bénéfices et l'image de couverture (*Image mise en avant*) ;
2. téléversez le **PDF** (champ « Fichier PDF envoyé »). Vous pouvez le remplacer à tout moment : les liens déjà envoyés pointeront vers la nouvelle version ;
3. personnalisez l'email : objet, contenu, bouton. Les variables `{prenom}`, `{titre}`, `{bouton}` et `{lien}` sont disponibles. Utilisez **Envoyer un email de test** ;
4. renseignez un identifiant de campagne (pour le CRM et les statistiques) ;
5. publiez, puis créez la version anglaise avec la boîte *Langues*.

**Fonctionnement.** Le visiteur saisit son prénom et son email. Le message de confirmation s'affiche et l'email part immédiatement. Le contact est créé ou mis à jour dans le CRM, avec le guide demandé et la source. Si l'envoi échoue, une nouvelle tentative est faite automatiquement toutes les 5 minutes, 4 fois au maximum. Une même demande répétée dans les 10 minutes ne génère pas de doublon. Chaque téléchargement est comptabilisé.

Le consentement marketing est une case **séparée, jamais pré-cochée**. Recevoir un guide n'inscrit pas à une liste de diffusion.

---

## 6. Emails automatiques

Allez dans *CRM & Contacts › Emails automatiques*.
- **Journal** : chaque envoi apparaît avec son statut (envoyé, nouvelle tentative, échec, adresse invalide), le nombre d'essais et les téléchargements. Le bouton **Renvoyer** sert en cas de besoin.
- **Modèles** : email du guide, accusé de réception du formulaire de contact, notification interne, chacun en FR et en EN. Un email de test est disponible pour chaque modèle.
- **Expéditeur, notifications et SMTP** : dans les réglages de cet écran, indiquez le nom et l'adresse d'expédition, l'adresse qui reçoit les notifications de nouvelles demandes, ainsi que les paramètres SMTP de la messagerie de Younes (hôte, port, identifiant, mot de passe). Il est recommandé d'utiliser une adresse du domaine du site, avec SPF et DKIM configurés chez l'hébergeur.

---

## 7. CRM intégré

Allez dans *CRM & Contacts › Contacts*.
- **Un contact par email** : si une personne revient (autre guide, formulaire de contact), sa fiche est complétée. Elle n'est pas dupliquée et les champs déjà renseignés ne sont jamais effacés par un champ vide.
- **Fiche contact** : coordonnées, statut, responsable, date de relance, observations, notes de suivi, historique complet (messages, guides demandés, emails), origine (page, UTM), preuve du consentement (texte, date, source) avec possibilité de retrait, et suppression définitive (droit à l'effacement).
- **Filtres** : recherche, source, statut, langue, organisation, consentement, responsable, ressource, objet, période, relances à faire.
- **Pipeline** : vue par colonnes avec les statuts Nouveau, À qualifier, Qualifié, Rendez-vous planifié, Proposition envoyée, Gagné, Perdu. Les statuts sont modifiables dans les réglages.
- **Export CSV** : il respecte les filtres, s'ouvre directement dans Excel (séparateur « ; », accents conservés), est réservé aux rôles autorisés et est tracé dans le journal.
- **Conservation** : les contacts inactifs sont supprimés automatiquement après 36 mois (durée réglable).

---

## 8. Statistiques

Allez dans *CRM & Contacts › Statistiques*. Vous y trouverez les pages vues, les visites, les formulaires soumis, les contacts créés, les guides demandés, les pages et articles les plus consultés, les offres consultées, les sources de trafic, les appareils, les langues, le taux de conversion par ressource et le pipeline. Ces mesures internes sont anonymes, agrégées et sans cookie. Pour aller plus loin (pays, durée, campagnes), renseignez l'identifiant Google Analytics 4 : il ne se charge qu'après l'accord du visiteur dans le bandeau cookies.

---

## 9. Rôles et accès

| Rôle | Peut faire |
|---|---|
| Super administrateur | Tout, y compris les extensions, les comptes et l'installation |
| Administrateur | Contenus, menus, CRM complet, emails, réglages du site, statistiques, journal. Pas d'accès aux extensions ni aux comptes |
| Responsable marketing | Contenus, ressources, CRM (avec export), emails, statistiques |
| Éditeur | Pages, articles, médias, menus, statistiques. Pas d'accès au CRM |
| Rédacteur (sans publication) | Rédige des articles soumis à validation |
| Consultation CRM | Lecture seule du CRM. Pas d'export, pas de modification |

Le *Journal d'activité* (dans *Réglages du site*) trace les connexions, les échecs de connexion, les exports, les suppressions et les changements de réglages.

---

## 10. Sécurité, SEO et conformité (déjà en place)

- **Sécurité** : blocage après 5 échecs de connexion (15 min), messages d'erreur neutres, XML-RPC désactivé, liste des utilisateurs masquée, en-têtes de sécurité, types et tailles de fichiers contrôlés (images 8 Mo, PDF 20 Mo, vidéos 100 Mo), images converties en WebP, anti-spam des formulaires (champ piège, délai minimal, limite par visiteur).
- **SEO** : titre, description et image de partage par page (boîte *SEO* de l'éditeur), balises Open Graph, hreflang FR/EN, données structurées (Personne, Article, Service), plan du site `/wp-sitemap.xml`, robots.txt, case « ne pas indexer », redirections 301, page 404 personnalisée. Si Yoast, Rank Math ou SEOPress est installé, le module SEO intégré se désactive automatiquement.
- **Cookies** : un bandeau avec trois boutons équivalents (Accepter, Refuser, Personnaliser) s'affiche dès qu'un outil de mesure est configuré. Les choix restent modifiables depuis le pied de page et la page « Gestion du consentement ».
- **Loi 09-08 / CNDP** : consentements séparés et horodatés, information à chaque formulaire, droits d'accès, de rectification et d'effacement depuis la fiche contact, durée de conservation, politique de confidentialité. Les formalités auprès de la CNDP restent à accomplir par le responsable du traitement.

---

## 11. Éléments à fournir ou valider avant la mise en ligne

1. **Photos réelles** de Younes : portrait, visuel fondateur, visuel méthode. Les images actuelles sont des visuels provisoires à la charte.
2. **Coordonnées** : email de réception des demandes, téléphone, liens des réseaux sociaux.
3. **Mentions légales et confidentialité** : adresse, ICE/RC, hébergeur, prestataires. Les zones `[À COMPLÉTER]` sont à remplir, et la validation par un conseil juridique est recommandée.
4. **Parcours et réalisations** : dates, organisations, logos autorisés, chiffres clés. Les textes actuels restent volontairement généraux.
5. **Méthode EPANWE** : niveau de détail à publier (nombre de compétences, d'impacts, de voies d'action).
6. **Guide PDF** : une version de démonstration de 3 pages est fournie et doit être remplacée par le guide définitif.
7. **Articles** : les 3 articles d'exemple sont à relire ou remplacer.
8. **Messagerie** : paramètres SMTP et adresse d'expédition.
9. **Mesure d'audience** : identifiants GA4, GTM ou Meta Pixel si souhaités.

---

## 12. Mise en ligne

La mise en ligne sur l'hébergement de production (Hostinger ou autre) nécessite :
- un accès administrateur à WordPress, ou un accès FTP/SFTP et à la base de données ;
- le nom de domaine pointé vers l'hébergement, avec HTTPS actif.

Il suffit ensuite de suivre la section 2. Le site a été testé sur une installation neuve à partir des deux fichiers zip.

---

## Composants tiers
- **WordPress** (GPL) et **Polylang** (GPL, gratuit) : gestion du bilingue.
- **Polices** Inter et Source Serif 4 (SIL Open Font License), hébergées sur le site : aucun appel à Google Fonts.
