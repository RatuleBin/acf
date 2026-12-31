<?php
/**
 * AF Echo Bay theme content.
 *
 * Central content store for the theme, mirroring the source website's
 * content model. All page templates read from the arrays here so the copy
 * lives in exactly one place.
 *
 * @package AF_Echo_Bay
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the full AF Echo Bay content array.
 *
 * @return array
 */
function afeb_content() {
	$images = array(
		'hero'        => 'home-hero.webp',
		'about'       => 'about-northwest-bc.webp',
		'contact'     => 'contact-northwest-bc.webp',
		'crane'       => 'crane-heavy-lift.webp',
		'electrical'  => 'electrical-instrumentation.webp',
		'environmental' => 'environmental-water-treatment.webp',
		'quarry'      => 'heavy-civil-quarry.webp',
		'millwright'  => 'millwright-mechanical.webp',
		'pipeline'    => 'pipeline-transmission.webp',
		'rebar'       => 'structural-steel-rebar.webp',
		'water'       => 'water-management-dewatering.webp',
	);

	$company = array(
		'name'          => 'AF Echo Bay',
		'email'         => 'info@afechobay.ca',
		'tagline'       => 'Building capacity. Creating opportunity. Delivering projects.',
		'footerTagline' => 'Building capacity. Creating opportunity. Delivering projects.',
		'locationLabel' => 'Territory / Location',
		'location'      => array( 'Gingolx, Nisga’a Nation', 'Nisga’a Territory, British Columbia, Canada' ),
		'heroEyebrow'   => 'NISGA’A TERRITORY · NORTHWEST BRITISH COLUMBIA',
		'copyright'     => '© AF Echo Bay. All rights reserved.',
	);

	$nav = array(
		array( 'label' => 'Home', 'path' => '/' ),
		array( 'label' => 'About', 'path' => '/about' ),
		array( 'label' => 'Services', 'path' => '/services' ),
		array( 'label' => 'Industries', 'path' => '/industries' ),
		array( 'label' => 'Partners', 'path' => '/partners' ),
		array( 'label' => 'Txaa Ṅitkws', 'path' => '/txaa-nitkws' ),
	);

	$hero = array(
		'eyebrow'   => $company['heroEyebrow'],
		'title'     => 'Building Capacity. Creating Opportunity. Delivering Projects.',
		'lead'      => 'AF Echo Bay is a Nisga’a-connected business focused on creating meaningful Indigenous participation in construction, infrastructure, energy, mining and industrial projects throughout Nisga’a Territory and Northwest British Columbia.',
		'sub'       => 'We connect project owners and prime contractors with experienced industry partners, specialized construction capability, equipment, workforce and regional knowledge.',
		'primary'   => 'Discuss a Project',
		'secondary' => 'Explore Partner Opportunities',
	);

	$industries = array(
		array(
			'slug'  => 'lng-energy',
			'name'  => 'LNG & Energy',
			'short' => 'Natural gas, pipelines, power, transmission and industrial facilities.',
			'long'  => 'Supporting LNG, natural gas, pipelines, power, transmission, substations, industrial facilities, civil works and related infrastructure.',
			'image' => $images['pipeline'],
			'alt'   => 'Pipeline and transmission infrastructure in a Northwest BC mountain landscape',
		),
		array(
			'slug'  => 'mining-natural-resources',
			'name'  => 'Mining & Natural Resources',
			'short' => 'Mine development, water, roads, aggregate and environmental work.',
			'long'  => 'Supporting mine development, site preparation, water management, roads, aggregate, heavy civil construction, equipment, foundations, environmental work and workforce requirements.',
			'image' => $images['quarry'],
			'alt'   => 'Heavy civil construction equipment at a Northwest BC site',
		),
		array(
			'slug'  => 'transportation-infrastructure',
			'name'  => 'Transportation & Infrastructure',
			'short' => 'Roads, rail, marine works, utilities and community infrastructure.',
			'long'  => 'Supporting roads, bridges, rail, marine infrastructure, breakwaters, industrial access, utilities and community infrastructure.',
			'image' => $images['crane'],
			'alt'   => 'Crane and rigging activity supporting infrastructure construction',
		),
		array(
			'slug'  => 'industrial-construction-maintenance',
			'name'  => 'Industrial Construction & Maintenance',
			'short' => 'New construction, expansions, shutdowns, turnarounds and maintenance programs.',
			'long'  => 'Supporting new construction, expansions, shutdowns, turnarounds, maintenance programs and long-term industrial operations.',
			'image' => $images['millwright'],
			'alt'   => 'Industrial construction and mechanical trade work',
		),
	);

	$industriesPage = array(
		'title'    => 'Industries We Support',
		'lead'     => 'AF Echo Bay pursues opportunities across LNG and energy, mining and natural resources, heavy civil construction, utilities and transmission, transportation infrastructure, marine and industrial projects, and long-term operations and maintenance.',
		'regional' => array(
			'eyebrow'  => 'A REGIONAL CONNECTION',
			'title'    => 'Nisga’a Territory and Northwest British Columbia.',
			'text'     => 'Regional relationships and a practical understanding of the area support our partnership-driven approach to project work.',
			'imageAlt' => 'Northwest British Columbia landscape',
		),
	);

	$homeSection = array(
		'industries' => array(
			'eyebrow' => 'WHERE WE WORK',
			'title'   => 'Industries We Support',
			'lead'    => 'Regional knowledge. Multi-industry reach.',
			'cta'     => 'Explore industries',
		),
		'participation' => array(
			'eyebrow'    => 'CREATING OPPORTUNITY',
			'title'      => 'Meaningful Indigenous Participation',
			'paragraphs' => array(
				'Our focus is on commercially meaningful participation that creates lasting value through Indigenous business opportunities, employment, training, capacity development and long-term industry relationships.',
				'For project owners and contractors, AF Echo Bay provides a practical connection between regional relationships and the specialized capability required to execute work safely and effectively.',
			),
			'cta'        => 'About AF Echo Bay',
		),
		'services' => array(
			'eyebrow' => 'OUR SERVICES',
			'title'   => 'Connected Capability for Complex Work',
			'lead'    => 'Specialized expertise for construction, infrastructure and industrial projects.',
			'cta'     => 'Explore all services',
		),
		'approach' => array(
			'eyebrow'     => 'OUR APPROACH',
			'title'       => 'Local Relationships. Proven Industry Capability.',
			'lead'        => 'Strong relationships. Experienced contractors. Regional understanding.',
			'paragraphs'  => array(
				'Major projects require more than equipment and manpower. They require strong relationships, experienced contractors and a practical understanding of how work gets delivered in the region.',
				'AF Echo Bay brings those elements together. Our network supports a broad range of industrial and construction requirements, from heavy civil and electrical work to water management, cranes, millwright services, reinforcing steel, environmental services, roads, rail, quarry materials and specialized site support.',
			),
			'capabilitiesTitle' => 'Core Capabilities',
			'capabilities' => array(
				'Heavy Civil & Infrastructure',
				'Electrical & Instrumentation',
				'Water Management & Dewatering',
				'Crane, Rigging & Heavy Lift',
				'Millwright, Welding & Mechanical Services',
				'Reinforcing Steel & Concrete Support',
				'Industrial Coatings, Fireproofing & Insulation',
				'Environmental, Remediation & Waste Management',
				'Pipeline & Transmission Infrastructure',
				'Quarry, Aggregate, Roads & Rail',
				'Equipment, Logistics & Site Services',
				'Workforce & Industrial Support',
			),
		),
		'cta' => array(
			'eyebrow' => 'START A CONVERSATION',
			'title'   => 'Have a project in mind?',
			'text'    => 'Connect with AF Echo Bay to discuss upcoming projects, contracting opportunities, specialized construction requirements and strategic partnerships.',
			'action'  => 'Discuss a Project',
		),
	);

	$approachItems = array(
		array(
			'index' => '01',
			'label' => 'PARTNERSHIPS',
			'title' => 'Partnership-driven',
			'text'  => 'We develop relationships with experienced companies whose capabilities can be matched to specific project requirements.',
		),
		array(
			'index' => '02',
			'label' => 'REGION',
			'title' => 'Regionally connected',
			'text'  => 'Nisga’a and Northwest British Columbia relationships support a practical understanding of the area and project work.',
		),
		array(
			'index' => '03',
			'label' => 'CAPABILITY',
			'title' => 'Multi-discipline capability',
			'text'  => 'Project teams can access a broad range of construction and industrial expertise across specialized scopes.',
		),
	);

	$aboutPage = array(
		'kicker'     => 'Partnership-driven. Regionally connected.',
		'title'      => 'About AF Echo Bay',
		'lead'       => 'AF Echo Bay was established to help connect major development in Northwest British Columbia with the contractors, equipment, people and specialized expertise required to deliver successful projects.',
		'paragraphs' => array(
			'Our approach is partnership-driven. Rather than attempting to perform every specialized scope internally, AF Echo Bay develops relationships with experienced companies whose capabilities can be matched to specific project requirements.',
			'This model allows project teams to access a broad range of construction and industrial expertise while supporting increased Indigenous participation and economic opportunity.',
		),
		'imageAlt'   => 'Northwest British Columbia mountain landscape and construction site',
		'bring'      => array(
			'kicker' => 'Relationships, experience and practical capability.',
			'title'  => 'What We Bring',
			'items'  => array(
				'Nisga’a and Northwest British Columbia relationships',
				'Experienced construction and industrial partners',
				'Broad multi-discipline project capability',
				'Local and Indigenous workforce opportunities',
				'Equipment and specialized technical resources',
				'Practical major-project and construction experience',
			),
		),
		'approach' => array(
			'kicker'     => 'Participation that creates lasting value.',
			'title'      => 'Our Approach',
			'paragraphs' => array(
				'We believe successful Indigenous-industry relationships must create value for everyone involved: communities, project owners, prime contractors and the companies performing the work.',
				'Our goal is to build relationships that extend beyond a single contract and contribute to sustainable long-term participation.',
			),
		),
	);

	$servicesPage = array(
		'eyebrow' => 'SERVICES',
		'title'   => 'Construction & Industrial Services',
		'lead'    => 'AF Echo Bay brings together specialized industry partners and proven service capabilities to support major projects in Nisga’a Territory and throughout Northwest British Columbia.',
		'intro'   => array(
			'eyebrow' => 'BROWSE THE SCOPES',
			'title'   => 'Find your scope.',
			'text'    => 'Eleven specialized service lines, delivered with experienced industry partners. Search by keyword — or use the scope index to jump straight to a discipline.',
		),
		'search'  => array(
			'label'       => 'Search services',
			'placeholder' => 'Try “dewatering”, “crane” or “fibre optics”…',
			'hint'        => 'Filters the scopes below as you type.',
			'emptyTitle'  => 'No scopes match that search.',
			'emptyText'   => 'Try a broader keyword, clear the search, or tell us what your project needs — there is likely a partner for it.',
			'clear'       => 'Clear search',
		),
		'cardCta' => 'Discuss this scope',
		'ctaTile' => array(
			'eyebrow' => 'SOMETHING ELSE?',
			'title'   => 'Don’t see your scope?',
			'text'    => 'Tell us what your project requires. AF Echo Bay connects owners and prime contractors with the partners, equipment and workforce to deliver it.',
			'action'  => 'Discuss a Project',
		),
		'engage'  => array(
			'eyebrow' => 'HOW ENGAGEMENT WORKS',
			'title'   => 'From scope to site support.',
			'text'    => 'A practical, partnership-driven process — regional relationships matched with proven capability.',
			'steps'   => array(
				array(
					'title' => 'Share your scope',
					'text'  => 'Tell us about the project, the work required and the timeline. One conversation is enough to start.',
				),
				array(
					'title' => 'We match the capability',
					'text'  => 'We connect your requirements with experienced industry partners, equipment and specialized resources.',
				),
				array(
					'title' => 'Deliver with regional support',
					'text'  => 'Work is delivered safely and effectively, backed by Nisga’a and Northwest BC relationships and know-how.',
				),
			),
		),
		'cta'     => array(
			'title'  => 'Need a specialized project scope?',
			'text'   => 'Talk with AF Echo Bay about the capability, partners and regional support your project requires.',
			'action' => 'Discuss a Project',
		),
	);

	$services = array(
		array(
			'slug'     => 'heavy-civil-infrastructure',
			'name'     => 'Heavy Civil & Infrastructure',
			'tags'     => array( 'Site preparation', 'Earthworks', 'Access roads', 'Drainage', 'Underground services' ),
			'text'     => 'Site preparation, earthworks, excavation, access roads, drainage, underground services, industrial site development, bridge and infrastructure support, transmission infrastructure and other major civil works.',
			'homeText' => 'Site preparation, earthworks, excavation, access roads, drainage and industrial site development.',
			'image'    => $images['quarry'],
			'alt'      => 'Heavy civil construction equipment at a Northwest BC site',
		),
		array(
			'slug'     => 'electrical-instrumentation',
			'name'     => 'Electrical & Instrumentation',
			'tags'     => array( 'Instrumentation', 'Controls', 'Fibre optics', 'Hydrovac', 'Horizontal drilling' ),
			'text'     => 'Electrical engineering and construction, instrumentation, controls, fibre optics, hydrovac services, horizontal drilling, access matting, logistics and rail-related civil construction and maintenance.',
			'homeText' => 'Electrical engineering and construction, instrumentation, controls, fibre optics, hydrovac and logistics.',
			'image'    => $images['electrical'],
			'alt'      => 'Electrical substation and industrial power infrastructure',
		),
		array(
			'slug'     => 'water-management-dewatering',
			'name'     => 'Water Management & Dewatering',
			'tags'     => array( 'Dewatering', 'Hydrotesting', 'Filtration', 'River diversion', 'Water treatment' ),
			'text'     => 'Wellpoint dewatering, hydrotesting, filtration, river diversion, water transfer, water treatment, environmental spill response, dredging and dewatering.',
			'homeText' => 'Wellpoint dewatering, hydrotesting, filtration, river diversion, water transfer and water treatment.',
			'image'    => $images['water'],
			'alt'      => 'Water management and dewatering equipment at an industrial site',
		),
		array(
			'slug' => 'crane-rigging-heavy-lift',
			'name' => 'Crane, Rigging & Heavy Lift',
			'tags'     => array( 'Mobile cranes', 'Rigging', 'Heavy lifting', 'Equipment setting', 'Shutdowns' ),
			'text' => 'Mobile crane services, rigging, heavy lifting, equipment setting, structural installation support, industrial maintenance, shutdowns and project-specific lifting requirements.',
			'image' => $images['crane'],
			'alt'   => 'Crane supporting a heavy lift at a construction site',
		),
		array(
			'slug' => 'millwright-welding-mechanical',
			'name' => 'Millwright, Welding & Mechanical',
			'tags'     => array( 'Welding', 'Machining', 'Fabrication', 'Mechanical construction', 'Industrial maintenance' ),
			'text' => 'Millwright services, welding, machining, mobile lifting, fabrication, mechanical construction and industrial maintenance support.',
			'image' => $images['millwright'],
			'alt'   => 'Industrial tradesperson performing welding work',
		),
		array(
			'slug' => 'reinforcing-steel-concrete-support',
			'name' => 'Reinforcing Steel & Concrete Support',
			'tags'     => array( 'Estimating', 'Detailing', 'Production', 'Installation' ),
			'text' => 'Estimating, detailing, production and installation of reinforcing steel for commercial, industrial, institutional and infrastructure projects.',
			'image' => $images['rebar'],
			'alt'   => 'Bundles of reinforcing steel bar for construction',
		),
		array(
			'slug' => 'coatings-fireproofing-insulation',
			'name' => 'Coatings, Fireproofing & Insulation',
			'tags'     => array( 'Industrial coatings', 'Blasting', 'Metalizing', 'Fireproofing', 'Insulation', 'Scaffolding' ),
			'text' => 'Industrial coatings, blasting, metalizing, fireproofing, scaffolding, hot and cold insulation and spray foam applications.',
			'image' => $images['millwright'],
			'alt'   => 'Industrial welding work, representing coatings and site finishing support',
		),
		array(
			'slug' => 'environmental-site-services',
			'name' => 'Environmental & Site Services',
			'tags'     => array( 'Remediation', 'Reclamation', 'Demolition', 'Water treatment', 'Waste management' ),
			'text' => 'Construction and mine-site water treatment, remediation and reclamation, demolition and decommissioning, pipe and tank cleaning, waste management and transportation.',
			'image' => $images['environmental'],
			'alt'   => 'Industrial water treatment pond at a Northwest BC site',
		),
		array(
			'slug' => 'quarry-aggregate-roads-rail',
			'name' => 'Quarry, Aggregate, Roads & Rail',
			'tags'     => array( 'Quarry development', 'Aggregate', 'Road construction', 'Rail support' ),
			'text' => 'Quarry development, processed construction materials, major road construction, rail operations and rail-related infrastructure support.',
			'image' => $images['quarry'],
			'alt'   => 'Quarry and aggregate earthworks in a mountainous region',
		),
		array(
			'slug' => 'pipeline-transmission-energy-infrastructure',
			'name' => 'Pipeline, Transmission & Energy Infrastructure',
			'tags'     => array( 'Pipelines', 'Transmission', 'Power infrastructure', 'Dams', 'Hydroelectric' ),
			'text' => 'Heavy civil support for pipelines, transmission systems, power infrastructure, dams, hydroelectric facilities and associated industrial construction.',
			'image' => $images['pipeline'],
			'alt'   => 'Large pipeline infrastructure under construction',
		),
		array(
			'slug' => 'equipment-logistics-site-support',
			'name' => 'Equipment, Logistics & Specialized Site Support',
			'tags'     => array( 'Equipment rental', 'Logistics', 'Remote site services', 'Camp support', 'Industrial air systems' ),
			'text' => 'Equipment rental and project support, transportation and logistics, industrial technology and operational technology support, remote site services, camp support, industrial air systems and other specialized project requirements.',
			'image' => $images['crane'],
			'alt'   => 'Crane and heavy equipment supporting a construction site',
		),
	);

	$partnersPage = array(
		'kicker' => 'Specialists in their field. Connected for the project.',
		'title'  => 'Industry Partners',
		'lead'   => 'AF Echo Bay works with experienced companies that bring specialized capability, strong project experience and the ability to support major construction and industrial work.',
		'broader' => array(
			'eyebrow' => 'BROADER PROJECT CAPABILITY',
			'title'   => 'More capability to meet project needs.',
			'text'    => 'AF Echo Bay also has access to broader specialized capability in heavy civil infrastructure, transmission and pipeline construction, quarry and processed materials, major road and railway work, industrial technology, remote camp and site services, equipment support, industrial air systems and related project services.',
		),
	);

	$partners = array(
		array(
			'name'         => 'Chemco Energy',
			'text'         => 'Electrical engineering, instrumentation, civil construction, fibre optics, hydrovac, horizontal drilling, logistics, access matting and rail civil services.',
			'capabilities' => array(
				'Electrical engineering', 'Instrumentation', 'Civil construction', 'Fibre optics',
				'Hydrovac', 'Horizontal drilling', 'Logistics', 'Access matting', 'Rail civil services',
			),
		),
		array(
			'name'         => 'NCS Fluid Handling Systems',
			'text'         => 'Dewatering, hydrotesting, filtration, river diversion, water transfer, water treatment and environmental spill response.',
			'capabilities' => array(
				'Dewatering', 'Hydrotesting', 'Filtration', 'River diversion', 'Water transfer',
				'Water treatment', 'Environmental spill response',
			),
		),
		array(
			'name'         => 'Advanced Millwright Services',
			'text'         => 'Millwright, welding, machining, mobile lifting and industrial safety services.',
			'capabilities' => array( 'Millwright', 'Welding', 'Machining', 'Mobile lifting', 'Industrial safety' ),
		),
		array(
			'name'         => 'Park Derochie',
			'text'         => 'Industrial coatings, fireproofing, blasting, metalizing, scaffolding, insulation and spray foam.',
			'capabilities' => array(
				'Industrial coatings', 'Fireproofing', 'Blasting', 'Metalizing', 'Scaffolding',
				'Insulation', 'Spray foam',
			),
		),
		array(
			'name'         => 'A&H Steel',
			'text'         => 'Full-service reinforcing steel estimating, detailing, production and installation for industrial and infrastructure projects.',
			'capabilities' => array( 'Estimating', 'Detailing', 'Production', 'Installation', 'Reinforcing steel' ),
		),
		array(
			'name'         => 'Secure Energy',
			'text'         => 'Water treatment, remediation and reclamation, demolition and decommissioning, pipe and tank cleaning, dredging, dewatering, waste management and transportation.',
			'capabilities' => array(
				'Water treatment', 'Remediation and reclamation', 'Demolition and decommissioning',
				'Pipe and tank cleaning', 'Dredging', 'Dewatering', 'Waste management', 'Transportation',
			),
		),
		array(
			'name'         => 'McIntyre Crane & Rigging',
			'text'         => 'Crane, rigging and heavy-lift support for industrial construction, infrastructure, maintenance and project execution.',
			'capabilities' => array( 'Crane', 'Rigging', 'Heavy-lift support', 'Maintenance', 'Project execution' ),
		),
	);

	$txaaPage = array(
		'kicker'    => 'Experience brought together for major work.',
		'title'     => 'Txaa Ṅitkws Industrial Services',
		'lead'      => 'Txaa Ṅitkws Industrial Services was formed by AF Echo Bay Construction Group and WB Melback, bringing together extensive industrial construction experience across EPCM, electrical, mechanical, heavy civil construction, water management, concrete and reinforcing steel, and waste management services.',
		'paragraph' => 'The model was developed to combine Indigenous participation and regional relationships with experienced industrial construction capability. That foundation continues to inform AF Echo Bay’s partnership-driven approach to pursuing and supporting major projects.',
		'imageAlt'  => 'Northwest British Columbia mountain and lake landscape',
		'capability' => array(
			'kicker' => 'Multi-discipline experience.',
			'title'  => 'Areas of Capability',
			'items'  => array(
				'Project and construction management',
				'Heavy civil construction',
				'Electrical and mechanical construction',
				'Water management and environmental services',
				'Concrete and reinforcing steel',
				'Industrial site and specialized construction services',
			),
		),
	);

	$contactPage = array(
		'eyebrow'   => 'CONTACT',
		'title'     => 'Let’s Build Something Together',
		'lead'      => 'Whether you are a project owner seeking capable Indigenous participation, a prime contractor preparing for work in Northwest British Columbia, or an experienced construction company interested in regional opportunities, AF Echo Bay welcomes the conversation.',
		'paragraph' => 'Contact AF Echo Bay to discuss upcoming projects, contracting opportunities, specialized construction requirements and strategic partnerships.',
		'formTitle' => 'Get in Touch',
		'emailCta'  => 'Email AF Echo Bay',
		'imageAlt'  => 'Northwest British Columbia landscape near Nisga’a Territory',
		'findUs'    => array(
			'eyebrow' => 'FIND US',
			'title'   => 'Gingolx, Nisga’a Nation.',
		),
	);

	$regionMap = array(
		'hub'     => array( 'name' => 'Gingolx, Nisga’a Nation', 'lon' => -129.9558, 'lat' => 54.9942 ),
		'centres' => array(
			array( 'name' => 'Terrace', 'lon' => -128.6035, 'lat' => 54.5189 ),
			array( 'name' => 'Kitimat', 'lon' => -128.6553, 'lat' => 54.0539 ),
			array( 'name' => 'Prince Rupert', 'lon' => -130.325, 'lat' => 54.3122 ),
		),
		'legend' => array(
			array( 'label' => 'Gingolx, Nisga’a Nation', 'kind' => 'hub' ),
			array( 'label' => 'Regional centres', 'kind' => 'centre' ),
		),
		'note' => 'Schematic representation · Not to scale',
	);

	return array(
		'images'         => $images,
		'company'        => $company,
		'nav'            => $nav,
		'hero'           => $hero,
		'industries'     => $industries,
		'industriesPage' => $industriesPage,
		'homeSection'    => $homeSection,
		'approachItems'  => $approachItems,
		'aboutPage'      => $aboutPage,
		'servicesPage'   => $servicesPage,
		'services'       => $services,
		'partnersPage'   => $partnersPage,
		'partners'       => $partners,
		'txaaPage'       => $txaaPage,
		'contactPage'    => $contactPage,
		'regionMap'      => $regionMap,
	);
}
