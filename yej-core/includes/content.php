<?php
/**
 * Contenu initial FR / EN (propositions éditoriales du cahier des charges, à valider).
 * Utilisé une seule fois par l'installateur : ensuite, tout se modifie dans l'administration.
 */

defined( 'ABSPATH' ) || exit;

function yej_content_pages() {
	return array(
		'home'      => array( 'fr' => array( 'Accueil', 'accueil' ), 'en' => array( 'Home', 'home' ) ),
		'about'     => array( 'fr' => array( 'À propos', 'a-propos' ), 'en' => array( 'About', 'about' ) ),
		'expertise' => array( 'fr' => array( 'Expertise & Offres', 'expertise-offres' ), 'en' => array( 'Expertise & Services', 'expertise-services' ) ),
		'method'    => array( 'fr' => array( 'Méthode EPANWE', 'methode-epanwe' ), 'en' => array( 'The EPANWE Method', 'epanwe-method' ) ),
		'articles'  => array( 'fr' => array( 'Articles', 'articles' ), 'en' => array( 'Articles', 'articles' ) ),
		'resources' => array( 'fr' => array( 'Ressources', 'ressources' ), 'en' => array( 'Resources', 'resources' ) ),
		'contact'   => array( 'fr' => array( 'Contact', 'contact' ), 'en' => array( 'Contact', 'contact' ) ),
		'legal'     => array( 'fr' => array( 'Mentions légales', 'mentions-legales' ), 'en' => array( 'Legal Notice', 'legal-notice' ) ),
		'privacy'   => array( 'fr' => array( 'Politique de confidentialité', 'politique-de-confidentialite' ), 'en' => array( 'Privacy Policy', 'privacy-policy' ) ),
		'cookies'   => array( 'fr' => array( 'Politique relative aux cookies', 'politique-cookies' ), 'en' => array( 'Cookie Policy', 'cookie-policy' ) ),
		'cookieprefs' => array( 'fr' => array( 'Gestion du consentement', 'preferences-cookies' ), 'en' => array( 'Cookie Preferences', 'cookie-preferences' ) ),
	);
}

/**
 * Corps des pages composées.
 *
 * @param string $role Rôle de la page.
 * @param string $l    Langue.
 * @param array  $u    URLs des pages (par rôle) dans la langue.
 * @param array  $m    IDs des médias.
 */
function yej_content_page_body( $role, $l, $u, $m ) {
	$fr = 'fr' === $l;
	$B  = 'YEJ_B';

	switch ( $role ) {
		case 'home':
			$hero = $B::section(
				$B::columns(
					array(
						$B::column(
							$B::p( $fr ? 'Fondateur d’EPANWE · Entrepreneur' : 'Founder of EPANWE · Entrepreneur', 'yej-eyebrow' )
							. $B::h( 'Younes El Jaouhari', 1, 'yej-hero-name' )
							. $B::p( $fr ? 'Expert en épanouissement des jeunes &amp; développement des capacités humaines.' : 'Youth Development &amp; Human Capabilities Expert.', 'yej-hero-role' )
							. $B::p( $fr ? 'Développer les capacités des jeunes, c’est construire les possibilités de demain.' : 'Empowering Young People to Shape Tomorrow.', 'yej-hero-tagline' )
							. $B::p( $fr ? 'Entrepreneur et fondateur d’EPANWE, j’accompagne les organisations dans la conception de programmes contribuant au développement des compétences, des capacités et de l’épanouissement des jeunes.' : 'Entrepreneur and founder of EPANWE, I help organizations design programmes that support young people’s skills, capabilities and personal development.', 'yej-hero-desc' )
							. $B::buttons(
								array(
									array( $fr ? 'Découvrir mon parcours' : 'Discover My Journey', $u['about'], 'yej-btn-lime' ),
									array( $fr ? 'Parlons de votre projet' : 'Let’s Discuss Your Project', $u['contact'], 'yej-btn-outline' ),
								)
							)
							. $B::group( $B::p( 'Vision', 'yej-chip' ) . $B::p( $fr ? 'Méthode' : 'Method', 'yej-chip' ) . $B::p( 'Impact', 'yej-chip' ), array( 'layout' => 'flex', 'class' => 'yej-chips' ) ),
							'58%',
							'',
							'center'
						),
						$B::column( $B::image( $m['portrait'], $fr ? 'Portrait de Younes El Jaouhari' : 'Portrait of Younes El Jaouhari', 'yej-portrait', 'large' ), '42%', 'yej-portrait-col', 'center' ),
					),
					'',
					'center'
				),
				'navy',
				'yej-sec--hero'
			);

			$founder = $B::section(
				$B::columns(
					array(
						$B::column( $B::image( $m['founder'], '', 'yej-rounded yej-img-tall', 'large' ), '42%' ),
						$B::column(
							$B::p( $fr ? 'Le fondateur' : 'The founder', 'yej-eyebrow' )
							. $B::h( $fr ? 'Une carrière consacrée à la création, au management et au développement humain.' : 'A Career Dedicated to Innovation, Management and Human Development.' )
							. $B::p( $fr ? 'Mon parcours peut sembler diversifié, mais il possède un fil conducteur : la création de solutions de développement humain. De l’entrepreneuriat aux responsabilités institutionnelles dans le secteur de la jeunesse, j’ai appris à transformer des ambitions en programmes concrets.' : 'My journey may look diverse, but it has a common thread: creating human development solutions. From entrepreneurship to institutional responsibilities in the youth sector, I have learned to turn ambitions into concrete programmes.', 'yej-lead' )
							. $B::ul(
								$fr ? array( 'Une expérience entrepreneuriale, notamment dans les médias et le conseil.', 'Des fonctions de direction dans le domaine de la jeunesse.', 'Une contribution à des stratégies et programmes institutionnels.', 'Des collaborations avec des organismes internationaux.', 'La création d’EPANWE, une méthode d’épanouissement des jeunes.' ) : array( 'Entrepreneurial experience, including media and consulting.', 'Leadership roles in the youth sector.', 'Contributions to institutional strategies and programmes.', 'Collaborations with international organizations.', 'The creation of EPANWE, a youth development method.' ),
								'yej-checklist'
							)
							. $B::buttons( array( array( $fr ? 'Découvrir mon parcours' : 'Discover My Journey', $u['about'] ) ) ),
							'58%',
							'',
							'center'
						),
					),
					'',
					'center'
				),
				'white'
			);

			$cards = array(
				array( 'sprout', $fr ? 'Épanouissement des jeunes' : 'Youth Development', $fr ? 'Concevoir des espaces et des parcours qui permettent aux jeunes de découvrir leurs talents et de se réaliser.' : 'Designing spaces and pathways that help young people discover their talents and fulfil their potential.' ),
				array( 'growth', $fr ? 'Développement des compétences et des capacités humaines' : 'Skills & Human Capabilities Development', $fr ? 'Identifier les capacités à renforcer et structurer leur développement dans la durée.' : 'Identifying the capabilities to strengthen and structuring their development over time.' ),
				array( 'target', $fr ? 'Conception de programmes à impact' : 'Impact Programme Design', $fr ? 'Passer d’une succession d’activités à un programme cohérent, suivi et évaluable.' : 'Moving from a series of activities to a coherent, monitored and measurable programme.' ),
				array( 'compass', $fr ? 'Conseil stratégique en développement humain' : 'Strategic Human Development Advisory', $fr ? 'Accompagner institutions, fondations et entreprises dans leurs choix stratégiques.' : 'Supporting institutions, foundations and companies in their strategic choices.' ),
			);
			$items = array();
			foreach ( $cards as $c ) {
				$items[] = $B::card( $c[1], $c[2], $c[0], '', 'yej-card' ) ;
			}
			$expertise = $B::section(
				$B::head( $fr ? 'Expertise' : 'Expertise', $fr ? 'Mes domaines d’expertise' : 'Areas of Expertise', $fr ? 'Quatre domaines complémentaires pour aider les organisations à donner une structure et un sens à leurs actions en faveur des jeunes.' : 'Four complementary fields to help organizations bring structure and meaning to their work with young people.', true )
				. $B::grid( $items, '15rem' )
				. $B::buttons( array( array( $fr ? 'Voir les offres' : 'View services', $u['expertise'], 'yej-btn-outline' ) ), 'center' ),
				'ivory'
			);

			$vision = $B::section(
				$B::columns(
					array(
						$B::column(
							$B::p( 'Vision', 'yej-eyebrow' )
							. $B::h( $fr ? 'L’épanouissement des jeunes mérite plus que des intentions.' : 'Youth Development Deserves More Than Good Intentions.' )
							. $B::p( $fr ? 'Nous investissons dans les infrastructures, les équipements et les activités. Leur impact dépend pourtant des programmes et des capacités humaines qu’ils permettent de développer. Un bon programme jeunesse ne se résume pas à une succession d’activités : il s’appuie sur des objectifs clairs, un parcours cohérent et un suivi des progrès.' : 'We invest in infrastructure, equipment and activities. Yet their impact depends on the programmes and human capabilities they help develop. A good youth programme is more than a series of activities: it relies on clear objectives, a coherent pathway and progress monitoring.', 'yej-muted' ),
							'50%'
						),
						$B::column( $B::quote( $fr ? 'L’épanouissement des jeunes mérite plus que des intentions. <em>Il mérite une méthode.</em>' : 'Youth development deserves more than good intentions. <em>It deserves a method.</em>', 'Younes El Jaouhari' ), '50%', '', 'center' ),
					),
					'',
					'center'
				),
				'navy',
				'yej-deco-circles'
			);

			$offers = $B::section(
				$B::head( $fr ? 'Solutions & accompagnement' : 'Solutions & Support', $fr ? 'Transformer vos ambitions de développement humain en programmes structurés.' : 'Turning Your Human Development Ambitions into Structured Programmes.', '', false )
				. $B::dyn( 'offers', array( 'count' => 3, 'featured' => true, 'align' => 'wide' ) )
				. $B::buttons( array( array( $fr ? 'Toutes les offres' : 'All services', $u['expertise'], 'yej-btn-outline' ) ) ),
				'white'
			);

			$epanwe = $B::section(
				$B::columns(
					array(
						$B::column(
							$B::p( $fr ? 'Méthode EPANWE' : 'The EPANWE Method', 'yej-eyebrow' )
							. $B::h( $fr ? 'Une méthode pour accompagner le développement des capacités humaines.' : 'A Structured Approach to Developing Human Capabilities.' )
							. $B::p( $fr ? 'EPANWE propose une approche structurée de l’épanouissement des jeunes : comprendre chaque jeune, définir les capacités à développer, l’accompagner dans un parcours adapté et suivre ses progrès.' : 'EPANWE offers a structured approach to youth development: understanding each young person, defining the capabilities to develop, supporting them along a tailored pathway and monitoring their progress.' )
							. $B::ul( $fr ? array( 'Une approche fondée sur les capacités', 'Des parcours structurés', 'La personnalisation', 'La formation des intervenants', 'Des outils numériques', 'Le suivi des progrès' ) : array( 'A capability-based approach', 'Structured pathways', 'Personalisation', 'Facilitator training', 'Digital tools', 'Progress monitoring' ), 'yej-checklist' )
							. $B::buttons( array( array( $fr ? 'Découvrir la méthode EPANWE' : 'Explore the EPANWE Method', $u['method'] ) ) ),
							'55%',
							'',
							'center'
						),
						$B::column( $B::image( $m['method'], '', 'yej-rounded', 'large' ), '45%', '', 'center' ),
					),
					'',
					'center'
				),
				'beige'
			);

			$achievements = $B::section(
				$B::head( $fr ? 'Parcours & réalisations' : 'Journey & Achievements', $fr ? 'Des expériences concrètes au service des jeunes.' : 'Concrete Experience in the Service of Young People.', '', false )
				. $B::dyn( 'achievements', array( 'place' => 'home', 'count' => 4, 'align' => 'wide' ) ),
				'ivory'
			);

			$articles = $B::section(
				$B::head( 'Articles', $fr ? 'Réflexions & analyses' : 'Insights & Analysis', '', false )
				. $B::dyn( 'latest-posts', array( 'count' => 3, 'align' => 'wide' ) ),
				'white'
			);

			$lead = $B::section(
				$B::dyn(
					'resource-promo',
					array(
						'resource' => '0',
						'title'    => $fr ? 'Vous préparez un programme destiné aux jeunes ?' : 'Planning a Programme for Young People?',
						'text'     => $fr ? 'Découvrez les cinq questions essentielles à vous poser avant de commencer.' : 'Discover five essential questions to consider before getting started.',
						'button'   => $fr ? 'Télécharger le guide gratuit' : 'Download the Free Guide',
						'align'    => 'wide',
					)
				),
				'navy',
				'yej-deco-circles'
			);

			$cta = $B::section(
				$B::columns(
					array(
						$B::column( $B::h( $fr ? 'Construisons ensemble des programmes qui donnent du sens à l’action.' : 'Let’s Design Programmes That Turn Vision into Meaningful Action.', 2, 'yej-title-dot' ), '66.66%', '', 'center' ),
						$B::column( $B::buttons( array( array( $fr ? 'Parlons de votre projet' : 'Let’s Discuss Your Project', $u['contact'] ) ), 'right' ), '33.33%', '', 'center' ),
					),
					'',
					'center'
				),
				'beige',
				'yej-sec--tight'
			);
			return implode( "\n\n", array( $hero, $founder, $expertise, $vision, $offers, $epanwe, $achievements, $articles, $lead, $cta ) );

		case 'about':
			$intro = $B::section(
				$B::columns(
					array(
						$B::column(
							$B::p( $fr ? 'À propos' : 'About', 'yej-eyebrow' )
							. $B::h( 'Younes El Jaouhari', 1, 'yej-hero-name' )
							. $B::p( $fr ? 'Expert en épanouissement des jeunes &amp; développement des capacités humaines · Fondateur d’EPANWE · Entrepreneur · Chercheur en sciences du management' : 'Youth Development &amp; Human Capabilities Expert · Founder of EPANWE · Entrepreneur · Management Sciences Researcher', 'yej-hero-role' )
							. $B::p( $fr ? 'J’ai passé ma vie à créer : des projets, des entreprises, des programmes. Aujourd’hui, je consacre cette énergie à une conviction : chaque jeune mérite de pouvoir découvrir et développer ses capacités. Mon rôle est d’aider les organisations à concevoir et déployer des programmes structurés qui rendent cette ambition possible.' : 'I have spent my life creating: projects, companies, programmes. Today, I devote that energy to one conviction: every young person deserves the chance to discover and develop their capabilities. My role is to help organizations design and deploy structured programmes that make this ambition possible.', 'yej-hero-desc' )
							. $B::quote( $fr ? 'J’ai passé ma vie à créer. Aujourd’hui, je veux <em>contribuer à développer les capacités des jeunes.</em>' : 'I have spent my life creating. Today, I want <em>to help develop young people’s capabilities.</em>', 'Younes El Jaouhari' ),
							'58%',
							'',
							'center'
						),
						$B::column( $B::image( $m['portrait'], $fr ? 'Portrait de Younes El Jaouhari' : 'Portrait of Younes El Jaouhari', 'yej-portrait', 'large' ), '42%', 'yej-portrait-col', 'center' ),
					),
					'',
					'center'
				),
				'navy',
				'yej-sec--hero'
			);
			$journey = $B::section(
				$B::head( $fr ? 'Mon parcours' : 'My Journey', $fr ? 'Un fil conducteur : la création de solutions de développement humain.' : 'One Common Thread: Creating Human Development Solutions.', $fr ? 'Formation, entrepreneuriat, engagement institutionnel et EPANWE : les grandes étapes d’un parcours tourné vers l’action.' : 'Education, entrepreneurship, institutional commitment and EPANWE: the milestones of an action-driven journey.' )
				. $B::dyn( 'timeline', array( 'grouped' => true ) ),
				'ivory'
			);
			$vision = $B::section(
				$B::columns(
					array(
						$B::column( $B::p( $fr ? 'Ma vision' : 'My Vision', 'yej-eyebrow' ) . $B::h( $fr ? 'Faire de l’épanouissement des jeunes une dimension structurée et évaluable du développement humain.' : 'Making Youth Development a Structured and Measurable Dimension of Human Development.' ), '45%' ),
						$B::column(
							$B::p( $fr ? 'L’épanouissement d’un jeune ne se résume pas à le rendre heureux. Il englobe plusieurs dimensions du développement personnel et social : la découverte de ses talents, le renforcement de ses compétences et la capacité à se réaliser.' : 'Youth development is not simply about making young people happy. It encompasses several dimensions of personal and social development: discovering one’s talents, strengthening one’s skills and the capacity to fulfil one’s potential.' )
							. $B::p( $fr ? 'Mon expérience du terrain et des institutions m’a convaincu d’une chose : les activités ont plus d’impact lorsqu’elles ont un sens pour le jeune et qu’elles s’inscrivent dans un parcours structuré. C’est cette conviction qui a donné naissance à EPANWE.' : 'My field and institutional experience convinced me of one thing: activities have more impact when they make sense to the young person and are part of a structured pathway. This conviction gave birth to EPANWE.' ),
							'55%'
						),
					)
				),
				'navy',
				'yej-deco-circles'
			);
			$vals  = $fr ? array(
				array( 'heart', 'Humanité', 'Partir de la personne, de son histoire et de ses aspirations.' ),
				array( 'star', 'Excellence', 'Exiger de la rigueur dans la conception comme dans le suivi.' ),
				array( 'spark', 'Créativité', 'Inventer des solutions adaptées à chaque contexte.' ),
				array( 'flame', 'Courage', 'Oser transformer les pratiques lorsque l’impact l’exige.' ),
				array( 'handshake', 'Engagement', 'S’investir durablement aux côtés des jeunes et des organisations.' ),
			) : array(
				array( 'heart', 'Humanity', 'Starting from the person, their story and their aspirations.' ),
				array( 'star', 'Excellence', 'Demanding rigour in design as well as in follow-up.' ),
				array( 'spark', 'Creativity', 'Inventing solutions adapted to each context.' ),
				array( 'flame', 'Courage', 'Daring to transform practices when impact requires it.' ),
				array( 'handshake', 'Commitment', 'Investing for the long term alongside young people and organizations.' ),
			);
			$items = array();
			foreach ( $vals as $v ) {
				$items[] = $B::card( $v[1], $v[2], $v[0] );
			}
			$values = $B::section( $B::head( $fr ? 'Mes valeurs' : 'My Values', $fr ? 'Cinq valeurs qui guident chaque projet.' : 'Five Values That Guide Every Project.', '', true ) . $B::grid( $items, '12rem' ), 'white' );
			$refs   = $B::section( $B::head( $fr ? 'Réalisations & références' : 'Achievements & References', $fr ? 'Des réalisations au service des jeunes et des institutions.' : 'Achievements for Young People and Institutions.' ) . $B::dyn( 'achievements', array( 'place' => 'about', 'align' => 'wide' ) ), 'ivory' );
			$cta    = $B::cta( $fr ? 'Vous souhaitez développer un programme à impact ?' : 'Looking to Develop an Impactful Programme?', '', $fr ? 'Parlons de votre projet' : 'Let’s Discuss Your Project', $u['contact'] );
			return implode( "\n\n", array( $intro, $journey, $vision, $values, $refs, $cta ) );

		case 'expertise':
			$hero  = $B::section(
				$B::p( $fr ? 'Expertise & Offres' : 'Expertise & Services', 'yej-eyebrow' )
				. $B::h( $fr ? 'Des solutions pour transformer vos ambitions en programmes structurés.' : 'Solutions to Turn Your Ambitions into Structured Programmes.', 1, 'yej-narrow' )
				. $B::p( $fr ? 'Institutions, fondations, entreprises, établissements éducatifs : je vous accompagne de la définition de votre stratégie jeunesse jusqu’au déploiement d’un programme à l’échelle.' : 'Institutions, foundations, companies, schools: I support you from defining your youth strategy to deploying a programme at scale.', 'yej-lead yej-narrow' ),
				'navy',
				'yej-deco-circles'
			);
			$main  = $B::section(
				$B::head( $fr ? 'Offres principales' : 'Core services', $fr ? 'Une gamme progressive, du diagnostic au déploiement.' : 'A Progressive Range, from Assessment to Deployment.' )
				. $B::dyn( 'offers', array( 'count' => -1, 'kind' => 'main', 'layout' => 'detailed', 'align' => 'wide' ) ),
				'ivory'
			);
			$steps = array();
			foreach ( ( $fr ? array( array( '01', 'Diagnostic', 'Clarifier les besoins, les bénéficiaires et les objectifs.' ), array( '02', 'Pilote', 'Expérimenter une approche structurée auprès d’un groupe de jeunes.' ), array( '03', 'Déploiement', 'Étendre le programme et former les équipes.' ) ) : array( array( '01', 'Assessment', 'Clarify needs, beneficiaries and objectives.' ), array( '02', 'Pilot', 'Test a structured approach with a group of young people.' ), array( '03', 'Deployment', 'Scale the programme and train the teams.' ) ) ) as $s ) {
				$steps[] = $B::group( $B::p( $s[0], 'yej-step-n' ) . $B::h( $s[1], 3 ) . $B::p( $s[2] ), array( 'class' => 'yej-card yej-step', 'layout' => 'default' ) );
			}
			$path = $B::section( $B::head( $fr ? 'Démarche' : 'Approach', $fr ? 'Avancer étape par étape, à votre rythme.' : 'Moving Forward Step by Step, at Your Pace.', '', true ) . $B::grid( $steps, '15rem', 'yej-cards yej-steps' ), 'white' );
			$talks = $B::section(
				$B::columns(
					array(
						$B::column( $B::p( $fr ? 'Offre complémentaire' : 'Additional service', 'yej-eyebrow' ) . $B::h( $fr ? 'Conférences &amp; interventions d’expert' : 'Keynote Speaking &amp; Expert Talks' ) . $B::p( $fr ? 'Des interventions pour sensibiliser, inspirer et outiller les décideurs, les équipes et les acteurs éducatifs.' : 'Talks to raise awareness, inspire and equip decision-makers, teams and education stakeholders.', 'yej-muted' ) . $B::dyn( 'offers', array( 'count' => -1, 'kind' => 'complement' ) ), '45%' ),
						$B::column(
							$B::h( $fr ? 'Thématiques recommandées' : 'Recommended topics', 3 )
							. $B::ul( $fr ? array( 'L’épanouissement des jeunes, un enjeu de développement humain.', 'De l’éducation au développement des capacités.', 'Comment concevoir des programmes jeunesse à impact ?' ) : array( 'Youth development, a human development challenge.', 'From education to capability development.', 'How to design impactful youth programmes?' ), 'yej-checklist' )
							. $B::buttons( array( array( $fr ? 'Inviter Youness à intervenir' : 'Invite Youness to Speak', add_query_arg( 'objet', sanitize_title( 'Conférence ou intervention' ), $u['contact'] ) . '#yej-form', 'yej-btn-lime' ) ) ),
							'55%'
						),
					)
				),
				'navy'
			);
			$faq = $B::section(
				$B::head( 'FAQ', $fr ? 'Questions fréquentes' : 'Frequently Asked Questions', '', true )
				. $B::group(
					$B::details( $fr ? 'À qui s’adressent ces offres ?' : 'Who are these services for?', $fr ? 'Aux institutions publiques, fondations, directions RSE, organismes de développement et établissements éducatifs qui souhaitent concevoir ou renforcer un programme destiné aux jeunes.' : 'Public institutions, foundations, CSR departments, development organizations and schools wishing to design or strengthen a programme for young people.' )
					. $B::details( $fr ? 'Combien de temps dure un programme pilote ?' : 'How long does a pilot programme last?', $fr ? 'À titre indicatif, de 8 à 12 semaines, à adapter selon le nombre de jeunes, les ressources et vos objectifs.' : 'As a guide, 8 to 12 weeks, adapted to the number of young people, resources and your objectives.' )
					. $B::details( $fr ? 'Comment sont établis les tarifs ?' : 'How is pricing set?', $fr ? 'Chaque accompagnement fait l’objet d’une proposition sur mesure selon le périmètre, la durée et les livrables attendus.' : 'Each engagement is the subject of a tailored proposal based on scope, duration and expected deliverables.' )
					. $B::details( $fr ? 'Intervenez-vous en dehors du Maroc ?' : 'Do you work outside Morocco?', $fr ? 'Oui, les accompagnements peuvent être menés à distance ou sur site, en français ou en anglais.' : 'Yes, engagements can be carried out remotely or on site, in French or English.' ),
					array( 'class' => 'yej-narrow' )
				),
				'ivory'
			);
			$cta = $B::cta( $fr ? 'Vous avez un projet destiné aux jeunes ?' : 'Do You Have a Project for Young People?', $fr ? 'Échangeons sur vos enjeux et sur la formule la plus adaptée.' : 'Let’s discuss your challenges and the most suitable format.', $fr ? 'Discuter de votre projet' : 'Discuss Your Project', $u['contact'] );
			return implode( "\n\n", array( $hero, $main, $path, $talks, $faq, $cta ) );

		case 'method':
			$hero = $B::section(
				$B::columns(
					array(
						$B::column(
							$B::p( $fr ? 'Méthode EPANWE' : 'The EPANWE Method', 'yej-eyebrow' )
							. $B::h( $fr ? 'EPANWE — Une approche structurée de l’épanouissement des jeunes.' : 'EPANWE — A Structured Approach to Youth Development.', 1 )
							. $B::p( $fr ? 'Née de l’expérience de terrain et des travaux de recherche en sciences du management de Younes El Jaouhari, EPANWE aide les organisations à transformer leurs activités en parcours de développement cohérents, personnalisés et suivis.' : 'Born from Younes El Jaouhari’s field experience and research in management sciences, EPANWE helps organizations turn their activities into coherent, personalised and monitored development pathways.', 'yej-lead' ),
							'58%',
							'',
							'center'
						),
						$B::column( $B::image( $m['method'], '', 'yej-rounded', 'large' ), '42%', '', 'center' ),
					),
					'',
					'center'
				),
				'navy',
				'yej-sec--hero'
			);
			$why  = $B::section(
				$B::columns(
					array(
						$B::column( $B::p( $fr ? 'Pourquoi une méthode ?' : 'Why a method?', 'yej-eyebrow' ) . $B::h( $fr ? 'Les activités ont plus d’impact lorsqu’elles s’inscrivent dans un parcours.' : 'Activities Have More Impact When They Are Part of a Pathway.' ), '45%' ),
						$B::column(
							$B::p( $fr ? 'Les activités éducatives et parascolaires sont nombreuses et souvent de qualité. Mais sans objectifs clairs ni progression, elles restent une succession d’expériences dont les effets sont difficiles à observer.' : 'Educational and extracurricular activities are numerous and often of high quality. But without clear objectives or progression, they remain a series of experiences whose effects are hard to observe.' )
							. $B::p( $fr ? 'EPANWE apporte un cadre : partir des besoins de chaque jeune, sélectionner les capacités à développer, organiser des parcours cohérents, préparer les intervenants et suivre les évolutions.' : 'EPANWE provides a framework: starting from each young person’s needs, selecting the capabilities to develop, organising coherent pathways, preparing facilitators and monitoring progress.' ),
							'55%'
						),
					)
				),
				'white'
			);
			$found = array();
			foreach ( ( $fr ? array( array( 'sprout', 'Épanouissement', 'La finalité : permettre à chaque jeune de se réaliser.' ), array( 'book', 'Compétences', 'Les savoirs et savoir-faire à acquérir.' ), array( 'growth', 'Capacités', 'Ce que le jeune devient capable de faire et d’être.' ), array( 'users', 'Comportements', 'Les attitudes observables qui traduisent les progrès.' ), array( 'target', 'Points d’impact', 'Les effets recherchés, définis en amont.' ), array( 'route', 'Voies d’action', 'Les activités et expériences qui y contribuent.' ), array( 'compass', 'Parcours personnalisés', 'Une progression adaptée à chaque profil.' ) ) : array( array( 'sprout', 'Fulfilment', 'The purpose: enabling each young person to thrive.' ), array( 'book', 'Skills', 'The knowledge and know-how to acquire.' ), array( 'growth', 'Capabilities', 'What young people become able to do and to be.' ), array( 'users', 'Behaviours', 'The observable attitudes that reflect progress.' ), array( 'target', 'Impact points', 'The intended effects, defined upfront.' ), array( 'route', 'Courses of action', 'The activities and experiences that contribute.' ), array( 'compass', 'Personalised pathways', 'A progression adapted to each profile.' ) ) ) as $f ) {
				$found[] = $B::card( $f[1], $f[2], $f[0] );
			}
			$foundations = $B::section( $B::head( $fr ? 'Les fondements' : 'Foundations', $fr ? 'Les grandes dimensions de l’approche.' : 'The Key Dimensions of the Approach.', $fr ? 'La structure détaillée de la méthode (nombre de compétences, d’impacts et de voies d’action) est présentée lors des échanges avec les organisations partenaires.' : 'The detailed structure of the method (number of skills, impacts and courses of action) is presented in discussions with partner organizations.' ) . $B::grid( $found, '14rem' ), 'ivory' );
			$steps       = array();
			foreach ( ( $fr ? array( array( '1', 'Comprendre', 'Identifier les caractéristiques et les besoins du jeune.' ), array( '2', 'Définir', 'Sélectionner les capacités et objectifs à développer.' ), array( '3', 'Accompagner', 'Proposer un parcours comprenant des activités et des expériences adaptées.' ), array( '4', 'Suivre', 'Observer les évolutions et ajuster le parcours.' ) ) : array( array( '1', 'Understand', 'Identify the young person’s characteristics and needs.' ), array( '2', 'Define', 'Select the capabilities and objectives to develop.' ), array( '3', 'Support', 'Offer a pathway of adapted activities and experiences.' ), array( '4', 'Monitor', 'Observe progress and adjust the pathway.' ) ) ) as $s ) {
				$steps[] = $B::group( $B::p( $s[0], 'yej-step-n' ) . $B::h( $s[1], 3 ) . $B::p( $s[2] ), array( 'class' => 'yej-card yej-step', 'layout' => 'default' ) );
			}
			$how   = $B::section( $B::head( $fr ? 'Comment fonctionne la méthode ?' : 'How Does the Method Work?', $fr ? 'Quatre étapes, un parcours.' : 'Four Steps, One Pathway.', '', true ) . $B::grid( $steps, '13rem', 'yej-cards yej-steps' ), 'navy', 'yej-deco-circles' );
			$comps = array();
			foreach ( ( $fr ? array( array( 'compass', 'La méthode', 'Un cadre de référence pour structurer l’épanouissement.' ), array( 'strategy', 'Les programmes', 'Des programmes adaptés à chaque organisation.' ), array( 'route', 'Les parcours', 'Des parcours personnalisés et progressifs.' ), array( 'digital', 'Les outils numériques', 'Des outils pour organiser et suivre les parcours.' ), array( 'users', 'La formation des intervenants', 'Des équipes préparées à faire vivre la méthode.' ), array( 'chart', 'Le suivi et l’évaluation', 'Des indicateurs pour mesurer les progrès.' ) ) : array( array( 'compass', 'The method', 'A reference framework to structure youth development.' ), array( 'strategy', 'Programmes', 'Programmes adapted to each organization.' ), array( 'route', 'Pathways', 'Personalised, progressive pathways.' ), array( 'digital', 'Digital tools', 'Tools to organise and monitor pathways.' ), array( 'users', 'Facilitator training', 'Teams prepared to bring the method to life.' ), array( 'chart', 'Monitoring & evaluation', 'Indicators to measure progress.' ) ) ) as $c ) {
				$comps[] = $B::card( $c[1], $c[2], $c[0] );
			}
			$components = $B::section( $B::head( $fr ? 'Les composantes EPANWE' : 'EPANWE Components', $fr ? 'Un dispositif complet.' : 'A Complete Framework.' ) . $B::grid( $comps, '16rem' ), 'white' );
			$apps       = $B::section(
				$B::columns(
					array(
						$B::column( $B::p( 'Applications', 'yej-eyebrow' ) . $B::h( $fr ? 'Où la méthode peut-elle être utilisée ?' : 'Where Can the Method Be Used?' ), '45%' ),
						$B::column( $B::ul( $fr ? array( 'Établissements éducatifs', 'Programmes institutionnels', 'Centres de jeunesse', 'Projets territoriaux', 'Programmes d’engagement communautaire' ) : array( 'Schools and educational institutions', 'Institutional programmes', 'Youth centres', 'Territorial projects', 'Community engagement programmes' ), 'yej-checklist' ), '55%' ),
					)
				),
				'beige'
			);
			$refs = $B::section( $B::head( $fr ? 'Réalisations' : 'Case studies', $fr ? 'La méthode en action.' : 'The Method in Action.' ) . $B::dyn( 'achievements', array( 'place' => 'method', 'align' => 'wide' ) ), 'ivory' );
			$cta  = $B::cta( $fr ? 'Vous souhaitez découvrir comment intégrer cette approche dans votre organisation ?' : 'Interested in Exploring How This Approach Could Support Your Organization?', '', $fr ? 'Demander une présentation' : 'Request a Presentation', $u['contact'] );
			return implode( "\n\n", array( $hero, $why, $foundations, $how, $components, $apps, $refs, $cta ) );

		case 'resources':
			$hero = $B::section(
				$B::p( $fr ? 'Ressources' : 'Resources', 'yej-eyebrow' )
				. $B::h( $fr ? 'Des ressources gratuites pour concevoir des programmes jeunesse à impact.' : 'Free Resources to Design Impactful Youth Programmes.', 1, 'yej-narrow' )
				. $B::p( $fr ? 'Guides pratiques, fiches méthodologiques et études de cas : recevez-les directement par email.' : 'Practical guides, method sheets and case studies, delivered straight to your inbox.', 'yej-lead yej-narrow' ),
				'navy',
				'yej-deco-circles'
			);
			$list = $B::section( $B::dyn( 'resources-grid', array( 'align' => 'wide' ) ), 'ivory' );
			$next = $B::section( $B::head( $fr ? 'Bientôt' : 'Coming soon', $fr ? 'De nouvelles ressources en préparation.' : 'New Resources in Preparation.', $fr ? 'Du financement à l’impact : les fondamentaux d’un programme jeunesse structuré. Étude de cas : concevoir un programme d’épanouissement à l’échelle d’une communauté.' : 'From funding to impact: the fundamentals of a structured youth programme. Case study: designing a community-wide youth development programme.', true ), 'white', 'yej-sec--tight' );
			$cta  = $B::cta( $fr ? 'Une question sur votre projet ?' : 'A Question About Your Project?', '', $fr ? 'Parlons de votre projet' : 'Let’s Discuss Your Project', $u['contact'] );
			return implode( "\n\n", array( $hero, $list, $next, $cta ) );

		case 'contact':
			$hero = $B::section(
				$B::p( 'Contact', 'yej-eyebrow' )
				. $B::h( $fr ? 'Parlons de votre projet.' : 'Let’s Discuss Your Project.', 1, 'yej-narrow' )
				. $B::p( $fr ? 'Vous représentez une institution, une entreprise, une fondation ou un établissement éducatif et souhaitez développer un programme destiné aux jeunes ? Partagez les grandes lignes de votre projet.' : 'Are you representing an institution, company, foundation or educational organization looking to develop a programme for young people? Tell us about your project.', 'yej-lead yej-narrow' ),
				'navy',
				'yej-deco-circles'
			);
			$form = $B::section(
				$B::columns(
					array(
						$B::column( $B::group( $B::dyn( 'contact-form' ), array( 'class' => 'yej-card', 'layout' => 'default' ) ), '62%' ),
						$B::column(
							$B::h( $fr ? 'Coordonnées' : 'Contact details', 3 )
							. $B::dyn( 'contact-info' )
							. $B::separator()
							. $B::h( $fr ? 'Ce qui se passe ensuite' : 'What happens next', 3 )
							. $B::ul( $fr ? array( 'Vous recevez un accusé de réception par email.', 'Votre demande est étudiée avec attention.', 'Nous revenons vers vous pour convenir d’un premier échange.' ) : array( 'You receive an email acknowledgement.', 'Your request is carefully reviewed.', 'We get back to you to arrange a first conversation.' ), 'yej-checklist' ),
							'38%'
						),
					)
				),
				'ivory'
			);
			return $hero . "\n\n" . $form;

		case 'cookieprefs':
			return $B::p( $fr ? 'Vous pouvez à tout moment modifier vos choix concernant les cookies de mesure d’audience et publicitaires. Les cookies strictement nécessaires au fonctionnement du site ne peuvent pas être désactivés.' : 'You can change your choices about analytics and advertising cookies at any time. Cookies that are strictly necessary for the site to work cannot be disabled.' )
				. $B::dyn( 'cookie-settings' )
				. $B::p( sprintf( $fr ? 'Pour en savoir plus, consultez notre <a href="%s">politique relative aux cookies</a>.' : 'To learn more, see our <a href="%s">cookie policy</a>.', esc_url( $u['cookies'] ) ) );

		case 'legal':
			return $fr
				? $B::h( 'Éditeur du site' ) . $B::p( 'Le présent site est édité par Younes El Jaouhari.<br>Adresse professionnelle : [À COMPLÉTER]<br>Email : [À COMPLÉTER]<br>Téléphone : [À COMPLÉTER]<br>Identifiant légal (ICE / RC, le cas échéant) : [À COMPLÉTER]' ) . $B::h( 'Directeur de la publication' ) . $B::p( 'Younes El Jaouhari.' ) . $B::h( 'Hébergement' ) . $B::p( 'Hébergeur : [NOM, ADRESSE ET COORDONNÉES DE L’HÉBERGEUR À COMPLÉTER].' ) . $B::h( 'Conception' ) . $B::p( 'Direction stratégique et éditoriale : ELYSIUS. Réalisation : <a href="https://scorepersona.com/about">PERSONA</a>.' ) . $B::h( 'Propriété intellectuelle' ) . $B::p( 'L’ensemble des contenus de ce site (textes, images, logos, méthode EPANWE) est protégé. Toute reproduction sans autorisation préalable est interdite.' ) . $B::h( 'Données personnelles' ) . $B::p( sprintf( 'Le traitement des données personnelles est décrit dans la <a href="%s">politique de confidentialité</a>.', esc_url( $u['privacy'] ) ) )
				: $B::h( 'Publisher' ) . $B::p( 'This website is published by Younes El Jaouhari.<br>Business address: [TO BE COMPLETED]<br>Email: [TO BE COMPLETED]<br>Phone: [TO BE COMPLETED]<br>Legal identifier (ICE / RC, if applicable): [TO BE COMPLETED]' ) . $B::h( 'Publication director' ) . $B::p( 'Younes El Jaouhari.' ) . $B::h( 'Hosting' ) . $B::p( 'Host: [HOSTING PROVIDER NAME, ADDRESS AND CONTACT DETAILS TO BE COMPLETED].' ) . $B::h( 'Design' ) . $B::p( 'Strategic and editorial direction: ELYSIUS. Development: <a href="https://scorepersona.com/about">PERSONA</a>.' ) . $B::h( 'Intellectual property' ) . $B::p( 'All content on this site (texts, images, logos, the EPANWE method) is protected. Any reproduction without prior authorization is prohibited.' ) . $B::h( 'Personal data' ) . $B::p( sprintf( 'Personal data processing is described in the <a href="%s">privacy policy</a>.', esc_url( $u['privacy'] ) ) );

		case 'privacy':
			return $fr
				? $B::p( '<em>Document à valider par le responsable du traitement avec un conseil compétent, au regard de la loi 09-08 et des formalités applicables auprès de la CNDP.</em>' ) . $B::h( 'Responsable du traitement' ) . $B::p( 'Younes El Jaouhari — [ADRESSE ET EMAIL À COMPLÉTER].' ) . $B::h( 'Données collectées et finalités' ) . $B::ul( array( '<strong>Formulaire de contact</strong> : prénom, nom, email, téléphone, organisation, fonction, objet et message, pour répondre à votre demande et assurer le suivi de la relation professionnelle.', '<strong>Téléchargement de ressources</strong> : prénom et email (et, si vous les renseignez, nom, organisation, fonction, pays), pour vous envoyer la ressource demandée.', '<strong>Communications</strong> : uniquement si vous avez coché la case dédiée, pour vous adresser articles, actualités et invitations professionnelles.', '<strong>Statistiques</strong> : mesure d’audience anonyme et agrégée, et, avec votre accord, outils de mesure tiers.' ) ) . $B::h( 'Base légale' ) . $B::p( 'Votre demande (mesures précontractuelles), votre consentement pour les communications marketing et les cookies non essentiels, et l’intérêt légitime pour la sécurité du site.' ) . $B::h( 'Destinataires' ) . $B::p( 'Les données sont destinées à Younes El Jaouhari et aux personnes habilitées à gérer les demandes. Elles peuvent être traitées par des prestataires techniques (hébergement, envoi d’emails) : [LISTE À COMPLÉTER]. Tout transfert hors du Maroc est encadré conformément à la réglementation.' ) . $B::h( 'Durée de conservation' ) . $B::p( '3 ans à compter du dernier contact pour les prospects ; jusqu’au retrait du consentement pour les communications marketing.' ) . $B::h( 'Vos droits' ) . $B::p( 'Vous disposez d’un droit d’accès, de rectification, d’opposition et de suppression de vos données. Pour l’exercer, écrivez à [EMAIL À COMPLÉTER]. Vous pouvez également saisir la CNDP (www.cndp.ma).' ) . $B::h( 'Sécurité' ) . $B::p( 'Les données sont hébergées sur un serveur sécurisé (HTTPS), accessibles uniquement aux personnes autorisées, et font l’objet de sauvegardes régulières.' ) . $B::h( 'Cookies' ) . $B::p( sprintf( 'Voir la <a href="%s">politique relative aux cookies</a>.', esc_url( $u['cookies'] ) ) )
				: $B::p( '<em>Document to be validated by the data controller with qualified counsel, in light of Moroccan Law 09-08 and the applicable CNDP formalities.</em>' ) . $B::h( 'Data controller' ) . $B::p( 'Younes El Jaouhari — [ADDRESS AND EMAIL TO BE COMPLETED].' ) . $B::h( 'Data collected and purposes' ) . $B::ul( array( '<strong>Contact form</strong>: first name, last name, email, phone, organization, job title, subject and message, to answer your request and follow up on our professional relationship.', '<strong>Resource downloads</strong>: first name and email (and, if provided, last name, organization, job title, country), to send you the requested resource.', '<strong>Communications</strong>: only if you ticked the dedicated box, to send you articles, news and professional invitations.', '<strong>Statistics</strong>: anonymous, aggregated audience measurement and, with your consent, third-party analytics tools.' ) ) . $B::h( 'Legal basis' ) . $B::p( 'Your request (pre-contractual measures), your consent for marketing communications and non-essential cookies, and legitimate interest for site security.' ) . $B::h( 'Recipients' ) . $B::p( 'Data is intended for Younes El Jaouhari and authorised persons handling requests. It may be processed by technical providers (hosting, email delivery): [LIST TO BE COMPLETED]. Any transfer outside Morocco is governed by the applicable regulations.' ) . $B::h( 'Retention' ) . $B::p( '3 years from the last contact for prospects; until consent is withdrawn for marketing communications.' ) . $B::h( 'Your rights' ) . $B::p( 'You have the right to access, rectify, object to and delete your data. To exercise these rights, write to [EMAIL TO BE COMPLETED]. You may also contact the CNDP (www.cndp.ma).' ) . $B::h( 'Security' ) . $B::p( 'Data is hosted on a secure server (HTTPS), accessible only to authorised persons, and backed up regularly.' ) . $B::h( 'Cookies' ) . $B::p( sprintf( 'See the <a href="%s">cookie policy</a>.', esc_url( $u['cookies'] ) ) );

		case 'cookies':
			return $fr
				? $B::p( 'Un cookie est un petit fichier déposé sur votre appareil lors de la consultation d’un site.' ) . $B::h( 'Cookies utilisés' ) . $B::ul( array( '<strong>Nécessaires</strong> : mémorisation de votre langue et de vos choix de consentement. Toujours actifs.', '<strong>Mesure d’audience</strong> (Google Analytics, si activé) : uniquement avec votre accord.', '<strong>Publicité</strong> (pixel de mesure des campagnes, si activé) : uniquement avec votre accord.' ) ) . $B::p( 'Les statistiques internes du site sont anonymes, agrégées et n’utilisent aucun cookie.' ) . $B::h( 'Durée' ) . $B::p( 'Votre choix est conservé 6 mois.' ) . $B::h( 'Modifier vos choix' ) . $B::p( sprintf( 'Rendez-vous sur la page <a href="%s">Gestion du consentement</a> ou utilisez le lien « Gérer les cookies » en bas de chaque page.', esc_url( $u['cookieprefs'] ) ) )
				: $B::p( 'A cookie is a small file stored on your device when you visit a website.' ) . $B::h( 'Cookies we use' ) . $B::ul( array( '<strong>Necessary</strong>: remembering your language and consent choices. Always on.', '<strong>Analytics</strong> (Google Analytics, if enabled): only with your consent.', '<strong>Advertising</strong> (campaign measurement pixel, if enabled): only with your consent.' ) ) . $B::p( 'The site’s internal statistics are anonymous, aggregated and use no cookies.' ) . $B::h( 'Duration' ) . $B::p( 'Your choice is kept for 6 months.' ) . $B::h( 'Change your choices' ) . $B::p( sprintf( 'Visit the <a href="%s">Cookie Preferences</a> page or use the “Manage cookies” link at the bottom of every page.', esc_url( $u['cookieprefs'] ) ) );
	}
	return '';
}

function yej_content_offers() {
	return array(
		array(
			'icon' => 'compass', 'featured' => 1, 'complement' => 0,
			'fr' => array( 'Diagnostic & Stratégie d’Impact Jeunesse', 'diagnostic-strategie-impact-jeunesse', 'Accompagner les organisations dans la définition de programmes destinés aux jeunes et aux communautés.', 'Offre 01', 'Institutions, fondations, entreprises et organismes de développement.', 'Accompagner une organisation dans la définition d’un programme de développement humain adapté à sa communauté.', "Analyse des besoins\nIdentification des bénéficiaires\nDéfinition des objectifs\nIdentification des capacités à développer\nStructuration du programme\nFeuille de route\nRecommandations de suivi", '', 'Une note stratégique et un plan de déploiement.', 'Discuter de votre projet' ),
			'en' => array( 'Youth Impact Assessment & Strategy', 'youth-impact-assessment-strategy', 'Helping organizations define programmes for young people and communities.', 'Service 01', 'Institutions, foundations, companies and development organizations.', 'Helping an organization define a human development programme suited to its community.', "Needs analysis\nBeneficiary identification\nObjective setting\nIdentification of capabilities to develop\nProgramme structuring\nRoadmap\nMonitoring recommendations", '', 'A strategic memo and a deployment plan.', 'Discuss Your Project' ),
		),
		array(
			'icon' => 'sprout', 'featured' => 1, 'complement' => 0,
			'fr' => array( 'Programme Pilote d’Épanouissement des Jeunes', 'programme-pilote-epanouissement-jeunes', 'Expérimenter une approche structurée d’épanouissement auprès d’un groupe de jeunes.', 'Offre 02', 'Établissements éducatifs, institutions et fondations.', 'Concevoir et expérimenter un programme d’épanouissement auprès d’un groupe de jeunes avant un éventuel déploiement élargi.', "Diagnostic initial\nDéfinition des objectifs\nConception des parcours\nPréparation des intervenants\nMise en œuvre\nSuivi\nBilan", 'Programme pilote de 8 à 12 semaines, à adapter à vos besoins.', '', 'Étudier un programme pilote' ),
			'en' => array( 'Youth Development Pilot Programme', 'youth-development-pilot-programme', 'Testing a structured youth development approach with a group of young people.', 'Service 02', 'Schools, institutions and foundations.', 'Designing and testing a youth development programme with a group of young people before a possible wider rollout.', "Initial assessment\nObjective setting\nPathway design\nFacilitator preparation\nImplementation\nMonitoring\nReview", 'An 8 to 12-week pilot, adapted to your needs.', '', 'Explore a Pilot Programme' ),
		),
		array(
			'icon' => 'building', 'featured' => 1, 'complement' => 0,
			'fr' => array( 'Déploiement Institutionnel de la Méthode EPANWE', 'deploiement-institutionnel-methode-epanwe', 'Déployer à l’échelle un programme structuré d’épanouissement des jeunes.', 'Offre 03', 'Organismes publics, entreprises, fondations et réseaux éducatifs.', 'Accompagner une organisation dans le déploiement d’un programme structuré d’épanouissement des jeunes.', "Conception stratégique\nAdaptation de la méthode\nOrganisation des parcours\nFormation\nOutils numériques\nDéploiement\nSuivi et évaluation", 'Contrat sur mesure.', '', 'Demander une présentation' ),
			'en' => array( 'Institutional Deployment of the EPANWE Method', 'institutional-deployment-epanwe-method', 'Deploying a structured youth development programme at scale.', 'Service 03', 'Public bodies, companies, foundations and education networks.', 'Supporting an organization in deploying a structured youth development programme.', "Strategic design\nMethod adaptation\nPathway organisation\nTraining\nDigital tools\nDeployment\nMonitoring and evaluation", 'Tailored contract.', '', 'Request a Presentation' ),
		),
		array(
			'icon' => 'mic', 'featured' => 0, 'complement' => 1,
			'fr' => array( 'Conférences & Interventions d’Expert', 'conferences-interventions-expert', 'Des interventions pour sensibiliser, inspirer et outiller décideurs et équipes.', 'Offre complémentaire', 'Institutions, entreprises, écoles, événements et réseaux professionnels.', 'Partager une vision et des repères concrets sur l’épanouissement des jeunes et la conception de programmes à impact.', "L’épanouissement des jeunes, un enjeu de développement humain\nDe l’éducation au développement des capacités\nComment concevoir des programmes jeunesse à impact ?", 'Conférence, table ronde, atelier ou intervention en séminaire.', '', 'Inviter Youness à intervenir' ),
			'en' => array( 'Keynote Speaking & Expert Talks', 'keynote-speaking-expert-talks', 'Talks to raise awareness, inspire and equip decision-makers and teams.', 'Additional service', 'Institutions, companies, schools, events and professional networks.', 'Sharing a vision and practical guidance on youth development and impactful programme design.', "Youth development, a human development challenge\nFrom education to capability development\nHow to design impactful youth programmes?", 'Keynote, panel, workshop or seminar talk.', '', 'Invite Youness to Speak' ),
		),
	);
}

function yej_content_milestones() {
	return array(
		array( 'formation', 'fr' => array( 'Parcours en management', 'Une formation en management qui structure l’approche stratégique et organisationnelle des projets.' ), 'en' => array( 'Management education', 'Management training that shapes a strategic and organisational approach to projects.' ) ),
		array( 'formation', 'fr' => array( 'Formation en informatique et télécommunications', 'Une culture technique qui nourrit aujourd’hui le développement des outils numériques d’EPANWE.' ), 'en' => array( 'IT and telecommunications training', 'A technical background that now supports the development of EPANWE’s digital tools.' ) ),
		array( 'formation', 'fr' => array( 'Travaux de recherche en sciences du management', 'Des recherches consacrées au développement des capacités humaines, qui fondent la dimension scientifique de la méthode.' ), 'en' => array( 'Research in management sciences', 'Research on human capability development that underpins the method’s scientific dimension.' ) ),
		array( 'entrepreneuriat', 'fr' => array( 'Création et développement de projets', 'Plusieurs initiatives entrepreneuriales menées de la conception au développement.' ), 'en' => array( 'Creating and developing ventures', 'Several entrepreneurial initiatives led from concept to growth.' ) ),
		array( 'entrepreneuriat', 'fr' => array( 'Expérience dans les médias', 'Une expérience dans le secteur des médias, au service de la communication et du lien avec les publics.' ), 'en' => array( 'Media experience', 'Experience in the media sector, serving communication and audience engagement.' ) ),
		array( 'entrepreneuriat', 'fr' => array( 'Conseil et management', 'Des missions de conseil et de direction auprès d’organisations publiques et privées.' ), 'en' => array( 'Consulting and management', 'Consulting and leadership assignments for public and private organizations.' ) ),
		array( 'institutionnel', 'fr' => array( 'Responsabilités dans le secteur de la jeunesse', 'Des fonctions au service des politiques publiques de jeunesse et de leur mise en œuvre.' ), 'en' => array( 'Responsibilities in the youth sector', 'Roles serving public youth policies and their implementation.' ) ),
		array( 'institutionnel', 'fr' => array( 'Contribution à des stratégies et programmes', 'Participation à la conception de stratégies et de programmes destinés aux jeunes, y compris avec des organismes internationaux.' ), 'en' => array( 'Contributing to strategies and programmes', 'Contribution to the design of youth strategies and programmes, including with international organizations.' ) ),
		array( 'epanwe', 'fr' => array( 'Création d’EPANWE', 'La création d’une méthode et de programmes pour structurer l’épanouissement des jeunes, de la vision aux programmes réalisés.' ), 'en' => array( 'Founding EPANWE', 'Creating a method and programmes to structure youth development, from vision to delivered programmes.' ) ),
	);
}

function yej_content_achievements() {
	return array(
		array( 'strategy', array( 'home', 'about' ), 'publish', 'fr' => array( 'Développement de politiques jeunesse', 'Contribution à la conception et à la mise en œuvre de stratégies et de programmes publics destinés aux jeunes.' ), 'en' => array( 'Youth policy development', 'Contribution to the design and implementation of public youth strategies and programmes.' ) ),
		array( 'sprout', array( 'home', 'about', 'method' ), 'publish', 'fr' => array( 'Programmes d’épanouissement', 'Conception et déploiement de programmes d’épanouissement structurés autour des capacités des jeunes.' ), 'en' => array( 'Youth development programmes', 'Design and delivery of development programmes structured around young people’s capabilities.' ) ),
		array( 'users', array( 'home', 'about' ), 'publish', 'fr' => array( 'Expériences de direction', 'Direction d’équipes et de projets au sein d’organisations publiques et privées.' ), 'en' => array( 'Leadership roles', 'Leading teams and projects within public and private organizations.' ) ),
		array( 'globe', array( 'home', 'about' ), 'publish', 'fr' => array( 'Collaborations internationales', 'Collaborations professionnelles avec des organismes internationaux, selon les références validées.' ), 'en' => array( 'International collaborations', 'Professional collaborations with international organizations, according to validated references.' ) ),
		array( 'building', array( 'method' ), 'draft', 'fr' => array( 'Programme d’épanouissement de Zenata', 'Étude de cas à publier après autorisation et validation des informations.' ), 'en' => array( 'Zenata youth development programme', 'Case study to be published once authorised and validated.' ) ),
	);
}

function yej_content_categories() {
	return array(
		array( 'Épanouissement des jeunes', 'Youth Development' ),
		array( 'Éducation & développement humain', 'Education & Human Development' ),
		array( 'Management des compétences', 'Skills Management' ),
		array( 'Entrepreneuriat des jeunes', 'Youth Entrepreneurship' ),
		array( 'Politiques jeunesse', 'Youth Policy' ),
		array( 'Innovation sociale', 'Social Innovation' ),
		array( 'Réflexions & convictions', 'Insights & Perspectives' ),
	);
}

function yej_content_posts() {
	$B = 'YEJ_B';
	return array(
		array(
			'cat' => 0, 'img' => 'article2', 'days' => 18,
			'fr' => array(
				'L’épanouissement d’un jeune, ce n’est pas simplement le rendre heureux',
				'Épanouissement, divertissement, bien-être : des notions proches mais différentes. Clarifier ce concept central change la manière de concevoir les programmes.',
				$B::p( 'Lorsqu’on parle d’épanouissement des jeunes, on pense souvent à des moments agréables : une sortie, une activité sportive, un atelier créatif. Ces expériences ont leur valeur. Mais l’épanouissement va bien au-delà du divertissement.' )
				. $B::h( 'Une notion à plusieurs dimensions' )
				. $B::p( 'S’épanouir, c’est découvrir ses talents, renforcer ses compétences, développer sa confiance et sa capacité à agir. C’est une dynamique qui engage la personne dans la durée, sur le plan personnel comme sur le plan social.' )
				. $B::quote( 'L’épanouissement d’un jeune, ce n’est pas simplement le rendre heureux. C’est lui permettre de <em>découvrir ce dont il est capable.</em>', 'Younes El Jaouhari', 'wp-block-quote' )
				. $B::h( 'Pourquoi s’intéresser aux capacités ?' )
				. $B::p( 'Les capacités désignent ce qu’un jeune devient capable de faire et d’être. Les placer au centre d’un programme permet de passer d’une logique d’activités à une logique de progression : chaque expérience contribue à un objectif identifié.' )
				. $B::ul( array( 'Définir les capacités prioritaires pour un public donné.', 'Choisir des activités qui les mobilisent réellement.', 'Observer les évolutions et ajuster.' ) )
				. $B::p( 'C’est tout l’enjeu d’une approche structurée : donner du sens à chaque action, pour le jeune comme pour l’organisation qui l’accompagne.' ),
			),
			'en' => array(
				'Youth Development Is Not Simply About Making Young People Happy',
				'Development, entertainment, well-being: related but different notions. Clarifying this central concept changes the way programmes are designed.',
				$B::p( 'When we talk about youth development, we often think of enjoyable moments: an outing, a sports activity, a creative workshop. These experiences matter. But development goes far beyond entertainment.' )
				. $B::h( 'A multi-dimensional notion' )
				. $B::p( 'To thrive is to discover one’s talents, strengthen one’s skills, build confidence and the capacity to act. It is a long-term dynamic that engages the person, both personally and socially.' )
				. $B::quote( 'Youth development is not simply about making young people happy. It is about helping them <em>discover what they are capable of.</em>', 'Younes El Jaouhari', 'wp-block-quote' )
				. $B::h( 'Why focus on capabilities?' )
				. $B::p( 'Capabilities describe what a young person becomes able to do and to be. Putting them at the heart of a programme shifts the logic from activities to progression: every experience contributes to an identified objective.' )
				. $B::ul( array( 'Define priority capabilities for a given audience.', 'Choose activities that genuinely mobilise them.', 'Observe progress and adjust.' ) )
				. $B::p( 'This is what a structured approach is all about: giving meaning to every action, for young people and for the organizations that support them.' ),
			),
		),
		array(
			'cat' => 1, 'img' => 'article1', 'days' => 10,
			'fr' => array(
				'Un bon programme jeunesse ne se résume pas à une succession d’activités',
				'Les activités ont plus d’impact lorsqu’elles ont un sens pour le jeune et s’inscrivent dans un parcours. Trois leviers pour structurer un programme.',
				$B::p( 'Beaucoup de programmes destinés aux jeunes se construisent autour d’un calendrier d’activités. Le résultat est souvent riche en expériences, mais il reste difficile de dire ce que les jeunes en retirent.' )
				. $B::h( '1. Partir d’objectifs clairs' )
				. $B::p( 'Avant de choisir les activités, il faut savoir ce que l’on cherche à développer. Un objectif clair permet de sélectionner, d’ordonner et d’évaluer.' )
				. $B::h( '2. Construire un parcours' )
				. $B::p( 'Un parcours organise une progression : on découvre, on pratique, on approfondit. Chaque étape prépare la suivante.' )
				. $B::h( '3. Préparer les intervenants' )
				. $B::p( 'Les intervenants sont les premiers acteurs de l’impact. Leur préparation à la démarche est aussi importante que le contenu des activités.' )
				. $B::p( 'Vous préparez un programme destiné aux jeunes ? Le guide « 5 questions essentielles » vous aide à poser les bonnes bases.' ),
			),
			'en' => array(
				'A Good Youth Programme Is More Than a Series of Activities',
				'Activities have more impact when they make sense to young people and are part of a pathway. Three levers to structure a programme.',
				$B::p( 'Many youth programmes are built around a calendar of activities. The result is often rich in experiences, but it remains hard to say what young people actually gain from them.' )
				. $B::h( '1. Start from clear objectives' )
				. $B::p( 'Before choosing activities, you need to know what you want to develop. A clear objective makes it possible to select, sequence and evaluate.' )
				. $B::h( '2. Build a pathway' )
				. $B::p( 'A pathway organises a progression: discovering, practising, deepening. Each stage prepares the next.' )
				. $B::h( '3. Prepare the facilitators' )
				. $B::p( 'Facilitators are the first drivers of impact. Preparing them for the approach matters as much as the content of the activities.' )
				. $B::p( 'Planning a programme for young people? The “5 Essential Questions” guide helps you lay the right foundations.' ),
			),
		),
		array(
			'cat' => 6, 'img' => 'article3', 'days' => 3,
			'fr' => array(
				'Nous investissons dans les infrastructures. Investissons-nous suffisamment dans les capacités humaines ?',
				'Centres, équipements, espaces : les infrastructures sont indispensables. Leur impact dépend pourtant des programmes et des capacités humaines qu’elles permettent de développer.',
				$B::p( 'Ces dernières années, de nombreux territoires se sont dotés d’équipements destinés aux jeunes. C’est une avancée importante. Mais un bâtiment, aussi réussi soit-il, ne garantit pas à lui seul l’épanouissement de ceux qui le fréquentent.' )
				. $B::h( 'Le développement ne peut pas être uniquement matériel' )
				. $B::p( 'Ce qui fait la différence, ce sont les programmes qui s’y déroulent, les parcours proposés et la qualité de l’accompagnement. Autrement dit, les capacités humaines que l’on choisit de développer.' )
				. $B::h( 'Mieux articuler infrastructures et programmes' )
				. $B::p( 'Penser le programme dès la conception de l’infrastructure, former les équipes qui l’animeront, prévoir le suivi des résultats : autant de conditions pour que l’investissement produise un impact durable.' ),
			),
			'en' => array(
				'We Invest in Infrastructure. Are We Investing Enough in Human Capabilities?',
				'Centres, equipment, spaces: infrastructure is essential. Yet its impact depends on the programmes and human capabilities it helps develop.',
				$B::p( 'In recent years, many territories have invested in facilities for young people. This is an important step forward. But a building, however well designed, does not by itself guarantee the development of those who use it.' )
				. $B::h( 'Development cannot be only material' )
				. $B::p( 'What makes the difference is the programmes that take place there, the pathways offered and the quality of support. In other words, the human capabilities we choose to develop.' )
				. $B::h( 'Better linking infrastructure and programmes' )
				. $B::p( 'Designing the programme alongside the infrastructure, training the teams who will run it, planning how results will be monitored: these are the conditions for lasting impact.' ),
			),
		),
	);
}
