<?php
/**
 * Demo content dataset for the Dark Neon importer.
 */

defined( 'DARK_NEON_DEMO' ) || exit;

/**
 * Categories, in the order they are created.
 */
function dark_neon_demo_categories() {
	return [
		[
			'slug'        => 'documentary',
			'name'        => 'Documentary',
			'icon'        => 'fa-film',
			'seed'        => 'dn-cat-documentary',
			'description' => 'Long-form work shot over weeks rather than hours. Field reports, portraits of people who make things, and the occasional feature cut we could not stop editing.',
		],
		[
			'slug'        => 'tutorials',
			'name'        => 'Tutorials',
			'icon'        => 'fa-graduation-cap',
			'seed'        => 'dn-cat-tutorials',
			'description' => 'Step-by-step breakdowns of the shots, rigs and edits that show up in everything else on the site. Cheap gear, honest limits, no sponsor talk.',
		],
		[
			'slug'        => 'interviews',
			'name'        => 'Interviews',
			'icon'        => 'fa-microphone',
			'seed'        => 'dn-cat-interviews',
			'description' => 'Conversations with colourists, sound designers, projectionists and the people who quietly keep other people\'s films looking good.',
		],
		[
			'slug'        => 'live-sets',
			'name'        => 'Live Sets',
			'icon'        => 'fa-tower-broadcast',
			'seed'        => 'dn-cat-live',
			'description' => 'Single-take recordings from basements, rooftops and warehouses. Two cameras, one mixer feed, whatever the room sounded like on the night.',
		],
		[
			'slug'        => 'short-films',
			'name'        => 'Short Films',
			'icon'        => 'fa-video',
			'seed'        => 'dn-cat-shorts',
			'description' => 'Finished narrative pieces under twenty minutes, with the production notes attached so you can see where the money went.',
		],
		[
			'slug'        => 'behind-the-scenes',
			'name'        => 'Behind the Scenes',
			'icon'        => 'fa-camera-retro',
			'seed'        => 'dn-cat-bts',
			'description' => 'Set photography, rigging diagrams and the unglamorous middle of a shoot day. Mostly gaffer tape and waiting for cloud cover.',
		],
		[
			'slug'        => 'reviews',
			'name'        => 'Reviews',
			'icon'        => 'fa-star',
			'seed'        => 'dn-cat-reviews',
			'description' => 'Gear tested on real jobs rather than a bench. If a thing broke on location, that is the part of the review we lead with.',
		],
		[
			'slug'        => 'tech-talks',
			'name'        => 'Tech Talks',
			'icon'        => 'fa-microchip',
			'seed'        => 'dn-cat-tech',
			'description' => 'Codecs, colour pipelines, storage and the parts of post-production that decide whether a deadline is comfortable or not.',
		],
		[
			'slug'        => 'travel',
			'name'        => 'Travel',
			'icon'        => 'fa-plane',
			'seed'        => 'dn-cat-travel',
			'description' => 'Shoots that needed a ferry timetable. Location notes, permit headaches and what a place actually looks like at four in the morning.',
		],
		[
			'slug'        => 'music',
			'name'        => 'Music',
			'icon'        => 'fa-music',
			'seed'        => 'dn-cat-music',
			'description' => 'Music videos, session films and performance edits, plus the audio workflow that keeps a mixer feed in sync with three cameras.',
		],
		[
			'slug'        => 'gaming',
			'name'        => 'Gaming',
			'icon'        => 'fa-dice',
			'seed'        => 'dn-cat-gaming',
			'description' => 'Capture rigs, latency tests and the strange overlap between broadcast hardware and a desk with two machines on it.',
		],
		[
			'slug'        => 'archive',
			'name'        => 'Archive',
			'icon'        => 'fa-clock-rotate-left',
			'seed'        => 'dn-cat-archive',
			'description' => 'Tape transfers, broadcast idents and camcorder tests rescued from boxes. Digitised at the highest quality the format still allows.',
		],
	];
}

/**
 * Tags, with the descriptions shown on the tag archive hero.
 */
function dark_neon_demo_tags() {
	return [
		'handheld'          => 'Shots carried rather than mounted, and the shoulder rigs that make them watchable.',
		'anamorphic'        => 'Squeezed glass, oval highlights and the focus distances that come with them.',
		'colour-grading'    => 'Primaries, secondaries and the point where a look stops helping the story.',
		'sound-design'      => 'Everything the microphone did not capture on the day.',
		'lighting'          => 'Keys, fills and the practicals already in the room.',
		'low-budget'        => 'Work made for less than the rental invoice on a normal shoot.',
		'documentary'       => 'Non-fiction shooting, from single interviews to multi-week follows.',
		'interview'         => 'Two chairs, three lights and a conversation worth cutting down.',
		'timelapse'         => 'Intervalometers, ramping and holding a frame steady for six hours.',
		'drone'             => 'Aerial coverage, flight permissions and battery maths.',
		'night-shoot'       => 'Available light after dark, and the noise floor that comes with it.',
		'practical-effects' => 'Rain bars, fog, sparks and things built rather than rendered.',
		'editing'           => 'Assembly, structure and the cuts that saved a sequence.',
		'davinci'           => 'Resolve pages, node trees and round-trip headaches.',
		'premiere'          => 'Timeline workflow, dynamic link and project hygiene.',
		'lenses'            => 'Glass tests, character and what a coating actually changes.',
		'prime-lens'        => 'Fixed focal lengths and the discipline of moving your feet.',
		'zoom'              => 'Parfocal claims, breathing and when a zoom is the honest choice.',
		'monitors'          => 'Reference displays, field monitors and calibration you can afford.',
		'audio'             => 'Recorders, preamps, levels and the mix that arrives in post.',
		'foley'             => 'Footsteps, cloth and props recorded to picture.',
		'location-scouting' => 'Finding the room, then finding out who owns it.',
		'storyboard'        => 'Panels, shot lists and pre-visualisation that survives contact with the day.',
		'gimbal'            => 'Stabilised movement, horizon drift and balancing before you power up.',
		'tripod'            => 'Fluid heads, drag settings and locked-off frames.',
		'film-emulation'    => 'Grain, halation and print curves applied with restraint.',
		'log-profile'       => 'Flat capture, exposure discipline and the LUT you monitor through.',
		'proxies'           => 'Offline media, transcode times and conform accuracy.',
		'storage'           => 'Cards, shuttles, arrays and the backup that ran before wrap.',
		'archive'           => 'Preservation, migration and formats that outlive their players.',
		'broadcast'         => 'Delivery specs, safe areas and the rules that still apply.',
		'vhs'               => 'Tape transfers, tracking errors and honest generation loss.',
		'super-8'           => 'Small-gauge film, scanning options and the cost per minute.',
		'music-video'       => 'Performance coverage, playback sync and cutting to a track.',
		'live-set'          => 'Single-night recordings mixed from the desk feed.',
		'festival'          => 'Submissions, screening formats and what a programmer sees first.',
		'behind-the-scenes' => 'Set photography and the parts of the day nobody frames.',
		'colour-theory'     => 'Palettes, contrast and the reason a scene reads cold.',
		'camera-test'       => 'Charts, latitude tests and side-by-side rolls.',
		'workflow'          => 'The chain from card to master, and where it usually breaks.',
	];
}

/**
 * Posts, in publication order (oldest first).
 */
function dark_neon_demo_posts() {
	return [
		[
			'title'      => 'Night Circuit: A Neon Drive Through Kowloon',
			'categories' => [ 'documentary', 'travel' ],
			'tags'       => [ 'night-shoot', 'handheld', 'colour-grading', 'low-budget' ],
			'excerpt'    => 'Four nights in a rented hatchback with a camera clamped to the passenger window, chasing the last of the hand-painted signage.',
		],
		[
			'title'      => 'Building a Studio Rack From Salvaged Parts',
			'categories' => [ 'tutorials', 'tech-talks' ],
			'tags'       => [ 'low-budget', 'workflow', 'storage', 'audio' ],
			'excerpt'    => 'A full 12U rack assembled from server pulls, a broken road case and about ninety pounds of hardware nobody wanted.',
		],
		[
			'title'      => 'Interview: The Colourist Behind Midnight Static',
			'categories' => [ 'interviews' ],
			'tags'       => [ 'colour-grading', 'davinci', 'interview', 'colour-theory' ],
			'excerpt'    => 'Two hours on node structure, client sessions that go sideways, and why the first pass should never look finished.',
		],
		[
			'title'      => 'Live Set — Basement Frequencies, Vol. 9',
			'categories' => [ 'live-sets', 'music' ],
			'tags'       => [ 'live-set', 'audio', 'night-shoot', 'handheld' ],
			'excerpt'    => 'Two cameras, one desk feed and a room with no ventilation. Recorded in a single take at just past one in the morning.',
		],
		[
			'title'      => 'How We Shot a Feature on Two Prime Lenses',
			'categories' => [ 'tutorials', 'short-films' ],
			'tags'       => [ 'prime-lens', 'lenses', 'low-budget', 'workflow' ],
			'excerpt'    => 'A 35 and an 85, eighteen shooting days, and a shot list built around the constraint rather than in spite of it.',
		],
		[
			'title'      => 'Behind the Scenes: Rain Machines and Rented Fog',
			'categories' => [ 'behind-the-scenes' ],
			'tags'       => [ 'practical-effects', 'lighting', 'night-shoot', 'behind-the-scenes' ],
			'excerpt'    => 'What it takes to keep a street wet for six hours, and the neighbour negotiation nobody budgets for.',
		],
		[
			'title'      => 'Reviewed: The Cheapest Cine Lens That Doesn\'t Look Cheap',
			'categories' => [ 'reviews' ],
			'tags'       => [ 'lenses', 'camera-test', 'low-budget', 'prime-lens' ],
			'excerpt'    => 'Focus breathing, edge falloff and a coating that flares in a way we ended up designing shots around.',
		],
		[
			'title'      => 'Tech Talk — Colour Pipelines Without a Colour Suite',
			'categories' => [ 'tech-talks' ],
			'tags'       => [ 'colour-grading', 'monitors', 'log-profile', 'workflow' ],
			'excerpt'    => 'Calibrating a room you do not control, and the three checks that catch most of what a proper suite would have caught.',
		],
		[
			'title'      => 'Twelve Hours on the Seto Inland Sea',
			'categories' => [ 'travel', 'documentary' ],
			'tags'       => [ 'timelapse', 'drone', 'location-scouting', 'handheld' ],
			'excerpt'    => 'Six ferries, one intervalometer and a forecast that was wrong in the most useful possible way.',
		],
		[
			'title'      => 'Field Recording in a Dead Shopping Mall',
			'categories' => [ 'documentary', 'tech-talks' ],
			'tags'       => [ 'audio', 'sound-design', 'foley', 'location-scouting' ],
			'excerpt'    => 'Ninety minutes of room tone from a building with no tenants, and what it did to the final mix.',
		],
		[
			'title'      => 'The Grain Debate: Film Emulation in 2026',
			'categories' => [ 'tech-talks', 'reviews' ],
			'tags'       => [ 'film-emulation', 'colour-grading', 'colour-theory', 'davinci' ],
			'excerpt'    => 'Plate-based grain against procedural grain, tested on the same three shots at four different exposure levels.',
		],
		[
			'title'      => 'Short Film — "Copper Wire"',
			'categories' => [ 'short-films' ],
			'tags'       => [ 'low-budget', 'lighting', 'editing', 'festival' ],
			'excerpt'    => 'Eleven minutes, one location, and a sound mix that took longer than the shoot itself.',
		],
		[
			'title'      => 'Archive Dive: Broadcast Idents of the Late Nineties',
			'categories' => [ 'archive' ],
			'tags'       => [ 'archive', 'broadcast', 'vhs', 'colour-theory' ],
			'excerpt'    => 'Forty minutes of station identity pulled off tape, cleaned up as far as the format allows and left otherwise alone.',
		],
		[
			'title'      => 'Everything Wrong With Our First Documentary',
			'categories' => [ 'documentary', 'tutorials' ],
			'tags'       => [ 'documentary', 'editing', 'workflow', 'interview' ],
			'excerpt'    => 'A shot-by-shot post-mortem of a film we still like, made by people who did not know what they were doing.',
		],
		[
			'title'      => 'A Practical Guide to Lighting With Practicals',
			'categories' => [ 'tutorials', 'behind-the-scenes' ],
			'tags'       => [ 'lighting', 'practical-effects', 'low-budget', 'night-shoot' ],
			'excerpt'    => 'Bulb swaps, dimmer curves and how to make a table lamp carry an entire scene without cheating the exposure.',
		],
		[
			'title'      => 'Interview: Sound Designers Who Never Leave the Room',
			'categories' => [ 'interviews', 'tech-talks' ],
			'tags'       => [ 'sound-design', 'foley', 'interview', 'audio' ],
			'excerpt'    => 'On building a library from a single flat, and why almost nothing in a finished film was recorded on location.',
		],
		[
			'title'      => 'Live Set — Rooftop Transmission',
			'categories' => [ 'live-sets', 'music' ],
			'tags'       => [ 'live-set', 'music-video', 'audio', 'night-shoot' ],
			'excerpt'    => 'Golden hour into full dark on a roof with no power, running off two batteries and a very optimistic plan.',
		],
		[
			'title'      => 'Why We Stopped Using Zooms for Interviews',
			'categories' => [ 'tutorials', 'interviews' ],
			'tags'       => [ 'zoom', 'prime-lens', 'lenses', 'interview' ],
			'excerpt'    => 'A convenience that quietly flattened every subject we shot for two years, and the test that finally proved it.',
		],
		[
			'title'      => 'Route 47 at Four in the Morning',
			'categories' => [ 'travel', 'short-films' ],
			'tags'       => [ 'night-shoot', 'timelapse', 'handheld', 'location-scouting' ],
			'excerpt'    => 'An empty road, a full tank and the narrow window when the sodium lights are still on but the sky has already gone blue.',
		],
		[
			'title'      => 'Editing a 90-Minute Cut in Nine Days',
			'categories' => [ 'tech-talks', 'documentary' ],
			'tags'       => [ 'editing', 'premiere', 'proxies', 'workflow' ],
			'excerpt'    => 'Scene cards, a ruthless selects pass and a proxy workflow that meant nobody waited on a render.',
		],
		[
			'title'      => 'Reviewed: Three Budget Monitors, One Honest Answer',
			'categories' => [ 'reviews', 'tech-talks' ],
			'tags'       => [ 'monitors', 'camera-test', 'colour-grading', 'low-budget' ],
			'excerpt'    => 'Measured against a reference display in the same room, on the same signal, with the results printed rather than described.',
		],
		[
			'title'      => 'Behind the Scenes: The Corridor Shot',
			'categories' => [ 'behind-the-scenes', 'short-films' ],
			'tags'       => [ 'gimbal', 'lighting', 'practical-effects', 'behind-the-scenes' ],
			'excerpt'    => 'Ninety seconds of continuous movement, twenty-two takes, and a lighting cue that had to fire on a footstep.',
		],
		[
			'title'      => 'Tech Talk — Storage That Survives a Shoot',
			'categories' => [ 'tech-talks' ],
			'tags'       => [ 'storage', 'workflow', 'proxies', 'archive' ],
			'excerpt'    => 'Card rotation, two-copy rules and the shuttle drive that failed on the motorway with the only master on it.',
		],
		[
			'title'      => 'Short Film — "Static Bloom"',
			'categories' => [ 'short-films', 'music' ],
			'tags'       => [ 'music-video', 'anamorphic', 'colour-grading', 'festival' ],
			'excerpt'    => 'Seven minutes cut to a track that changed twice during the edit, shot on borrowed anamorphic glass.',
		],
		[
			'title'      => 'Documentary: The Last Video Rental in the Prefecture',
			'categories' => [ 'documentary', 'archive' ],
			'tags'       => [ 'documentary', 'interview', 'vhs', 'archive' ],
			'excerpt'    => 'Three visits over eight months to a shop with four thousand tapes and one remaining regular customer.',
		],
		[
			'title'      => 'Gaming Capture Without a Capture Card',
			'categories' => [ 'gaming', 'tutorials' ],
			'tags'       => [ 'workflow', 'low-budget', 'broadcast', 'storage' ],
			'excerpt'    => 'Software encoders, network streams and the latency budget that decides whether any of it is usable.',
		],
		[
			'title'      => 'Music Video Diary: Two Days, One Room',
			'categories' => [ 'music', 'behind-the-scenes' ],
			'tags'       => [ 'music-video', 'lighting', 'storyboard', 'low-budget' ],
			'excerpt'    => 'A production diary from a shoot with one set, four setups and a band who had never been on camera before.',
		],
		[
			'title'      => 'Archive Dive: Home Video Camcorder Tests',
			'categories' => [ 'archive', 'reviews' ],
			'tags'       => [ 'archive', 'vhs', 'camera-test', 'super-8' ],
			'excerpt'    => 'Nine consumer camcorders, one identical scene, and the resolution claims on the box compared with what reached the tape.',
		],
		[
			'title'      => 'How to Fake a Crane Shot for Nothing',
			'categories' => [ 'tutorials' ],
			'tags'       => [ 'gimbal', 'tripod', 'low-budget', 'storyboard' ],
			'excerpt'    => 'A step ladder, a monopod and a cut hidden in a whip pan. Not elegant, entirely convincing at twenty-four frames.',
		],
		[
			'title'      => 'Interview: A Projectionist Who Kept the Reels',
			'categories' => [ 'interviews', 'archive' ],
			'tags'       => [ 'interview', 'archive', 'super-8', 'broadcast' ],
			'excerpt'    => 'Forty years in the booth, two closures, and a storage unit that turned out to hold most of a regional cinema history.',
		],
		[
			'title'      => 'Travel Log — Ferries, Fog and Fourteen Rolls',
			'categories' => [ 'travel' ],
			'tags'       => [ 'super-8', 'location-scouting', 'film-emulation', 'handheld' ],
			'excerpt'    => 'Small-gauge film shot across a week of island crossings, scanned at 4K and left ungraded on purpose.',
		],
		[
			'title'      => 'Reviewed: The Monitor Hood Nobody Talks About',
			'categories' => [ 'reviews' ],
			'tags'       => [ 'monitors', 'camera-test', 'low-budget', 'workflow' ],
			'excerpt'    => 'Fifteen pounds of folded plastic that solved a problem two thousand pounds of display could not.',
		],
		[
			'title'      => 'Live Set — Harbour Warehouse, Closing Night',
			'categories' => [ 'live-sets', 'music' ],
			'tags'       => [ 'live-set', 'audio', 'night-shoot', 'festival' ],
			'excerpt'    => 'The final night in a building scheduled for demolition, recorded with three cameras and no second chances.',
		],
		[
			'title'      => 'Tech Talk — Why Your Proxies Are Slower Than Your Raws',
			'categories' => [ 'tech-talks' ],
			'tags'       => [ 'proxies', 'editing', 'storage', 'workflow' ],
			'excerpt'    => 'Codec choice, container overhead and the folder structure quietly forcing your machine to seek across a network share.',
		],
		[
			'title'      => 'Short Film — "Signal Loss"',
			'categories' => [ 'short-films', 'gaming' ],
			'tags'       => [ 'editing', 'sound-design', 'practical-effects', 'festival' ],
			'excerpt'    => 'Fourteen minutes assembled from screen capture, handheld coverage and a soundtrack built entirely from interference.',
		],
	];
}

/**
 * Body-copy fragments the importer assembles into post content.
 */
function dark_neon_demo_paragraphs() {
	return [
		'The plan was simple enough on paper, which is usually the first sign that the day will not go the way anyone drew it. We arrived with a shot list, three cases of gear and a rough idea of how long the light would hold.',
		'What follows is the part that is normally cut out of these write-ups: the setups that did not work, the compromises that made the schedule, and the two decisions that ended up carrying the whole piece.',
		'Every frame here was captured with equipment that would fit in the back of an estate car. That is not a boast about resourcefulness, it is a constraint that shaped the coverage from the first day onward.',
		'There is a version of this where we hired a bigger crew and solved most of these problems with money. It would have been faster. It is not obvious that it would have been better, and it certainly would not have been finishable.',
		'The edit ran long, as edits do. The first assembly came in at nearly double the final length and included an entire sequence that we still think is good and still had to remove.',
		'By the third day we had stopped fighting the weather and started building the schedule around it, which is the single most useful thing that happened on the whole production.',
		'Sound was the part we underestimated. It always is. The camera work forgives a great deal more than the mix does, and audiences notice the difference long before they can name it.',
		'None of this is prescriptive. It is what worked in one room, on one shoot, with one set of limitations. Take the parts that map onto your own and ignore the rest with a clear conscience.',
	];
}

/**
 * Headings used to break up the generated post bodies.
 */
function dark_neon_demo_headings() {
	return [
		'How the shoot was structured',
		'What the gear actually did',
		'The part that went wrong',
		'Notes from the edit',
		'What we would change',
	];
}

/**
 * Pull quotes used in the generated post bodies.
 */
function dark_neon_demo_quotes() {
	return [
		'You do not get a better film by adding equipment. You get a better film by removing the reasons a shot is not working.',
		'Every constraint on this production turned into a decision, and every decision turned into something the film needed.',
		'The best coverage we shot all week came from the setup we nearly cancelled because of the forecast.',
		'Nobody watching will know how the shot was made. That is the entire point of making it carefully.',
	];
}

/**
 * Bullet lists used in the generated post bodies.
 */
function dark_neon_demo_lists() {
	return [
		[
			'Scout in the same light you intend to shoot in, not at whatever hour you happen to be free.',
			'Build the shot list around one lens, then add the second only where the first genuinely cannot reach.',
			'Record thirty seconds of room tone before anyone touches a case.',
			'Back up before wrap, not on the drive home.',
		],
		[
			'One key, one bounce, and whatever is already switched on in the room.',
			'Meter for the highlight you cannot recover, then let the shadows fall where the scene wants them.',
			'Match colour temperature at the source rather than in the grade.',
			'Leave one practical slightly hot so the frame has somewhere to breathe.',
		],
		[
			'Transcode overnight, never during a session.',
			'Keep the offline media on the fastest volume, the masters on the safest one.',
			'Name the bins after scenes, not after dates.',
			'Export a reference cut every evening, even when nothing changed.',
		],
	];
}

/**
 * Ordered lists used in the generated post bodies.
 */
function dark_neon_demo_steps() {
	return [
		[
			'Block the scene with stand-ins while the lights are still cold.',
			'Set the key, then kill every other source and add back only what is missing.',
			'Run one take at full speed before adjusting anything else.',
			'Shoot the wide last, once the performance has settled.',
		],
		[
			'Ingest to the working volume and verify the checksum.',
			'Generate proxies at a quarter resolution in a codec the machine decodes in hardware.',
			'Sync audio against the mixer feed rather than the camera scratch track.',
			'Lock the assembly before anybody opens the colour page.',
		],
	];
}

/**
 * Table rows used in the generated post bodies.
 */
function dark_neon_demo_table() {
	return [
		'head' => [ 'Setup', 'Lens', 'Stop', 'Notes' ],
		'rows' => [
			[ 'Interior wide', '35mm', 'T2.8', 'Practicals dimmed to 40 per cent' ],
			[ 'Two shot', '50mm', 'T2.0', 'Bounce off the far wall only' ],
			[ 'Insert', '85mm', 'T1.8', 'Handheld, braced on the table edge' ],
			[ 'Exterior', '35mm', 'T4.0', 'Neutral density, no diffusion' ],
		],
	];
}

/**
 * Header section menu items.
 */
function dark_neon_demo_menu_top() {
	return [
		[ 'title' => 'Home', 'icon' => 'fa-house', 'home' => true ],
		[ 'title' => 'Latest', 'icon' => 'fa-fire', 'category' => 'documentary' ],
		[ 'title' => 'Categories', 'icon' => 'fa-folder-tree', 'page' => 'categories' ],
		[ 'title' => 'About', 'icon' => 'fa-circle-info', 'page' => 'about' ],
	];
}

/**
 * Header filter pills. Each pill points at a category and names its colour.
 */
function dark_neon_demo_menu_pills() {
	return [
		[ 'title' => 'Documentary', 'icon' => 'fa-film', 'category' => 'documentary', 'pill' => 'cyan' ],
		[ 'title' => 'Tutorials', 'icon' => 'fa-graduation-cap', 'category' => 'tutorials', 'pill' => 'pink' ],
		[ 'title' => 'Interviews', 'icon' => 'fa-microphone', 'category' => 'interviews', 'pill' => 'violet' ],
		[ 'title' => 'Live Sets', 'icon' => 'fa-tower-broadcast', 'category' => 'live-sets', 'pill' => 'amber' ],
		[ 'title' => 'Short Films', 'icon' => 'fa-video', 'category' => 'short-films', 'pill' => 'rose' ],
		[ 'title' => 'Reviews', 'icon' => 'fa-star', 'category' => 'reviews', 'pill' => 'teal' ],
		[ 'title' => 'Tech Talks', 'icon' => 'fa-microchip', 'category' => 'tech-talks', 'pill' => 'cyan' ],
		[ 'title' => 'Travel', 'icon' => 'fa-plane', 'category' => 'travel', 'pill' => 'pink' ],
		[ 'title' => 'Music', 'icon' => 'fa-music', 'category' => 'music', 'pill' => 'violet' ],
		[ 'title' => 'Gaming', 'icon' => 'fa-dice', 'category' => 'gaming', 'pill' => 'amber' ],
		[ 'title' => 'Archive', 'icon' => 'fa-clock-rotate-left', 'category' => 'archive', 'pill' => 'none' ],
	];
}

/**
 * Sidebar primary menu items.
 */
function dark_neon_demo_menu_sidebar() {
	return [
		[ 'title' => 'Home', 'icon' => 'fa-house', 'home' => true ],
		[ 'title' => 'Explore', 'icon' => 'fa-compass', 'page' => 'categories' ],
		[ 'title' => 'Documentary', 'icon' => 'fa-film', 'category' => 'documentary' ],
		[ 'title' => 'Live Sets', 'icon' => 'fa-tower-broadcast', 'category' => 'live-sets' ],
		[ 'title' => 'Short Films', 'icon' => 'fa-video', 'category' => 'short-films' ],
		[ 'title' => 'Archive', 'icon' => 'fa-clock-rotate-left', 'category' => 'archive' ],
		[ 'title' => 'Submit a Film', 'icon' => 'fa-paper-plane', 'page' => 'submit' ],
		[ 'title' => 'About', 'icon' => 'fa-circle-info', 'page' => 'about' ],
	];
}

/**
 * Sidebar friends. Every entry is an external link opened in a new tab.
 */
function dark_neon_demo_menu_friends() {
	return [
		[ 'title' => 'Vimeo Staff Picks', 'icon' => 'fa-brands fa-vimeo', 'url' => 'https://vimeo.com/channels/staffpicks' ],
		[ 'title' => 'No Film School', 'icon' => 'fa-brands fa-youtube', 'url' => 'https://www.youtube.com/@nofilmschool' ],
		[ 'title' => 'Twitch Creative', 'icon' => 'fa-brands fa-twitch', 'url' => 'https://www.twitch.tv/directory' ],
		[ 'title' => 'r/videography', 'icon' => 'fa-brands fa-reddit', 'url' => 'https://www.reddit.com/r/videography/' ],
		[ 'title' => 'Mastodon Film', 'icon' => 'fa-brands fa-mastodon', 'url' => 'https://mastodon.social/explore' ],
		[ 'title' => 'Bluesky Cinema', 'icon' => 'fa-brands fa-bluesky', 'url' => 'https://bsky.app/' ],
		[ 'title' => 'Our GitHub', 'icon' => 'fa-brands fa-github', 'url' => 'https://github.com/' ],
		[ 'title' => 'Internet Archive', 'icon' => 'fa-box-archive', 'url' => 'https://archive.org/details/movies' ],
	];
}

/**
 * Desktop sticky bar. The bar renders seven columns, so it takes seven items.
 */
function dark_neon_demo_menu_bar_desktop() {
	return [
		[ 'title' => 'Home', 'icon' => 'fa-house', 'home' => true ],
		[ 'title' => 'Docs', 'icon' => 'fa-film', 'category' => 'documentary' ],
		[ 'title' => 'Live', 'icon' => 'fa-tower-broadcast', 'category' => 'live-sets' ],
		[ 'title' => 'Shorts', 'icon' => 'fa-video', 'category' => 'short-films' ],
		[ 'title' => 'Tech', 'icon' => 'fa-microchip', 'category' => 'tech-talks' ],
		[ 'title' => 'Archive', 'icon' => 'fa-clock-rotate-left', 'category' => 'archive' ],
		[ 'title' => 'Search', 'icon' => 'fa-magnifying-glass', 'search' => true ],
	];
}

/**
 * Mobile sticky bar. The bar renders four columns, so it takes four items.
 */
function dark_neon_demo_menu_bar_mobile() {
	return [
		[ 'title' => 'Home', 'icon' => 'fa-house', 'home' => true ],
		[ 'title' => 'Browse', 'icon' => 'fa-compass', 'page' => 'categories' ],
		[ 'title' => 'Live', 'icon' => 'fa-tower-broadcast', 'category' => 'live-sets' ],
		[ 'title' => 'Search', 'icon' => 'fa-magnifying-glass', 'search' => true ],
	];
}

/**
 * Footer menu items.
 */
function dark_neon_demo_menu_footer() {
	return [
		[ 'title' => 'About', 'icon' => 'fa-circle-info', 'page' => 'about' ],
		[ 'title' => 'Contact', 'icon' => 'fa-envelope', 'page' => 'contact' ],
		[ 'title' => 'Submit', 'icon' => 'fa-paper-plane', 'page' => 'submit' ],
		[ 'title' => 'Categories', 'icon' => 'fa-folder-tree', 'page' => 'categories' ],
		[ 'title' => 'Privacy', 'icon' => 'fa-shield-halved', 'page' => 'privacy' ],
		[ 'title' => 'GitHub', 'icon' => 'fa-brands fa-github', 'url' => 'https://github.com/' ],
	];
}

/**
 * Pages created by the importer, keyed by the slug the menus refer to.
 */
function dark_neon_demo_pages() {
	return [
		'categories' => [
			'title'    => 'Categories',
			'slug'     => 'categories',
			'template' => 'template-pages/template-categories.php',
			'content'  => '<p>Every section of the archive, with the most recent work in each.</p>',
		],
		'about'      => [
			'title'   => 'About',
			'slug'    => 'about',
			'content' => '<p>Dark Neon is a small video archive run by three people who kept shooting after the jobs that paid for the gear dried up. Everything published here was made with equipment that fits in one car.</p>'
				. '<h2>What gets published</h2>'
				. '<p>Documentary work, short films, live recordings and the production notes behind them. If a piece was made for a client it is marked as such, and if a piece was paid for by a sponsor that appears on the page itself rather than in the description.</p>'
				. '<h2>How the archive is organised</h2>'
				. '<p>Categories describe the kind of work. Tags describe how it was made. Most people arrive through a tag, which is why the tag descriptions are written to stand on their own.</p>',
		],
		'contact'    => [
			'title'   => 'Contact',
			'slug'    => 'contact',
			'content' => '<p>The fastest route is the form below. Screening requests, press enquiries and takedown notices are all read by a person, usually within two working days.</p>'
				. '<h2>Press and licensing</h2>'
				. '<p>Stills, one-sheets and delivery masters are available for anything published here. Say which piece and which format and we will send a link rather than an attachment.</p>',
		],
		'submit'     => [
			'title'   => 'Submit a Film',
			'slug'    => 'submit',
			'content' => '<p>Submissions are open year round and there is no fee. We watch everything, and we reply to everything, including the pieces we do not take.</p>'
				. '<h2>What we need</h2>'
				. '<ul><li>A private link that does not expire for at least sixty days.</li><li>Running time, shooting format and finishing resolution.</li><li>One paragraph on how it was made, not on what it is about.</li></ul>',
		],
		'privacy'    => [
			'title'   => 'Privacy Policy',
			'slug'    => 'privacy-policy',
			'content' => '<p>This site stores the minimum it needs to work: a session for logged-in editors, a counter for view and like totals, and nothing that identifies a visitor.</p>'
				. '<h2>Analytics</h2>'
				. '<p>View counts are aggregate and stored against the post rather than the visitor. No third-party analytics script is loaded on any page.</p>'
				. '<h2>Comments</h2>'
				. '<p>Comment authors supply a name and an email address. The email address is never published and is used only to spot repeat spam.</p>',
		],
	];
}

/**
 * Comment authors used for the generated discussion threads.
 */
function dark_neon_demo_comment_authors() {
	return [
		[ 'name' => 'Mira Oyelaran', 'email' => 'mira@example.com', 'url' => 'https://example.com/mira' ],
		[ 'name' => 'Tobias Renn', 'email' => 'tobias@example.com', 'url' => '' ],
		[ 'name' => 'Saoirse Lamb', 'email' => 'saoirse@example.com', 'url' => 'https://example.com/saoirse' ],
		[ 'name' => 'Kenji Aramaki', 'email' => 'kenji@example.com', 'url' => '' ],
		[ 'name' => 'Delphine Roux', 'email' => 'delphine@example.com', 'url' => '' ],
		[ 'name' => 'Owen Brackley', 'email' => 'owen@example.com', 'url' => 'https://example.com/owen' ],
	];
}

/**
 * Comment bodies used for the generated discussion threads.
 */
function dark_neon_demo_comment_bodies() {
	return [
		'The section on the lighting setup answered a question I have been asking on three forums for a month. Thank you for printing the actual stop rather than describing it.',
		'Watched this twice. The second time entirely for the sound mix, which is doing far more work than the picture is getting credit for.',
		'Curious whether you would still make the same lens choice on a longer schedule, or whether that was purely a constraint of the days you had.',
		'We tried a version of this workflow on a corporate job last week and the transcode times alone justified it. Two evenings saved.',
		'The bit about scouting in the same light is the single most useful sentence on this whole site.',
		'Any chance of a follow-up on the audio chain? The gear list is there but not the levels you were riding.',
		'Genuinely surprised by the monitor comparison. I would have bet on the opposite result and I would have been wrong.',
		'Been following since the first archive post. This is the one I will be sending to people who ask what the site is.',
	];
}

/**
 * Theme mods applied by the importer.
 */
function dark_neon_demo_theme_mods() {
	return [
		'dark_neon_mode'                     => 'video',
		'dark_neon_home_heading'                 => 'Recommended',
		'dark_neon_archive_heading'              => 'Posts',
		'dark_neon_sponsor_top_enable'           => true,
		'dark_neon_sponsor_top_size'             => 'large',
		'dark_neon_sponsor_top_scope'            => 'both',
		'dark_neon_sponsor_top_badge'            => 'Sponsor',
		'dark_neon_sponsor_top_title'            => 'Vault Optics — Rehoused Vintage Primes',
		'dark_neon_sponsor_top_text'             => 'Soviet and Zeiss glass rehoused to a modern cine barrel, matched sets, consistent front diameters. Ships worldwide with a fortnight to change your mind.',
		'dark_neon_sponsor_top_cta_label'        => 'Browse the vault',
		'dark_neon_sponsor_top_url'              => 'https://example.com/vault-optics',
		'dark_neon_sponsor_enable'               => true,
		'dark_neon_sponsor_size'                 => 'large',
		'dark_neon_sponsor_scope'                => 'both',
		'dark_neon_sponsor_badge'                => 'Sponsor',
		'dark_neon_sponsor_title'                => 'Halide Rental — Cine Glass by the Week',
		'dark_neon_sponsor_text'                 => 'Anamorphic and spherical sets, insured, delivered to set and collected on wrap. Ten per cent off the first booking for anyone who found them here.',
		'dark_neon_sponsor_cta_label'            => 'Visit Halide Rental',
		'dark_neon_sponsor_url'                  => 'https://example.com/halide-rental',
		'dark_neon_sponsor_position'             => 'end',
		'dark_neon_sponsor_interval'             => 4,
		'dark_neon_sponsor_single_top_enable'    => true,
		'dark_neon_sponsor_single_top_size'      => 'small',
		'dark_neon_sponsor_single_top_badge'     => 'Sponsor',
		'dark_neon_sponsor_single_top_title'     => 'Grainhouse — Scan and Restore',
		'dark_neon_sponsor_single_top_text'      => 'Super 8 through 35mm scanned at 4K wet-gate, dust and scratch work by hand. Turnaround quoted in days, not months.',
		'dark_neon_sponsor_single_top_cta_label' => 'Get a quote',
		'dark_neon_sponsor_single_top_url'       => 'https://example.com/grainhouse',
		'dark_neon_sponsor_single_enable'        => true,
		'dark_neon_sponsor_single_size'          => 'small',
		'dark_neon_sponsor_single_badge'         => 'Presented by',
		'dark_neon_sponsor_single_title'         => 'Nightshift Post — Colour and Finishing',
		'dark_neon_sponsor_single_text'          => 'A two-suite finishing house that takes short films on the same terms as commercials. Grade, conform and delivery masters under one roof.',
		'dark_neon_sponsor_single_cta_label'     => 'See their work',
		'dark_neon_sponsor_single_url'           => 'https://example.com/nightshift-post',
		'dark_neon_footer_text'              => 'Dark Neon — an independent video archive. Everything here was shot by three people and one very tired car.',
	];
}

/**
 * Menu name and item list for every theme location, keyed by location slug.
 */
function dark_neon_demo_locations() {
	return [
		'top'             => [ 'Header — Sections', dark_neon_demo_menu_top() ],
		'pills'           => [ 'Header — Filter Pills', dark_neon_demo_menu_pills() ],
		'sidebar_primary' => [ 'Sidebar — Primary', dark_neon_demo_menu_sidebar() ],
		'friends'         => [ 'Sidebar — Friends', dark_neon_demo_menu_friends() ],
		'bar_desktop'     => [ 'Sticky Bar — Desktop', dark_neon_demo_menu_bar_desktop() ],
		'bar_mobile'      => [ 'Sticky Bar — Mobile', dark_neon_demo_menu_bar_mobile() ],
		'footer'          => [ 'Footer', dark_neon_demo_menu_footer() ],
	];
}

/**
 * Public sample clips, tried in order until one downloads.
 */
function dark_neon_demo_clip_sources() {
	return [
		'https://download.samplelib.com/mp4/sample-5s.mp4',
		'https://filesamples.com/samples/video/mp4/sample_640x360.mp4',
		'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',
	];
}
