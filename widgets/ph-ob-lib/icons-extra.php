<?php
/**
 * Extra line icons (24px, stroke style) found in the Email Marketing, Attio and HubSpot designs.
 * Merged into the shared library by lib.php, so every icon select lists them.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'database-stack' => array(
		'label' => 'Database stack',
		'paths' => '<ellipse cx="12" cy="5" rx="8" ry="3"></ellipse><path d="M4 5v14c0 1.7 3.6 3 8 3s8-1.3 8-3V5M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3"></path>',
	),
	'branch' => array(
		'label' => 'Branch / merge',
		'paths' => '<circle cx="6" cy="6" r="3"></circle><circle cx="18" cy="18" r="3"></circle><path d="M6 9v3a3 3 0 0 0 3 3h6"></path>',
	),
	'briefcase' => array(
		'label' => 'Briefcase',
		'paths' => '<rect x="3" y="7" width="18" height="13" rx="2"></rect><path d="M9 7V4h6v3"></path>',
	),
	'chart-line' => array(
		'label' => 'Line chart',
		'paths' => '<path d="M3 3v18h18"></path><path d="M7 15l4-4 3 3 6-7"></path>',
	),
	'link' => array(
		'label' => 'Link',
		'paths' => '<path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"></path><path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"></path>',
	),
	'bolt' => array(
		'label' => 'Bolt',
		'paths' => '<path d="M13 2L3 14h9l-1 8 10-12h-9z"></path>',
	),
	'user' => array(
		'label' => 'User',
		'paths' => '<circle cx="12" cy="8" r="4"></circle><path d="M4 21a8 8 0 0 1 16 0"></path>',
	),
	'workflow' => array(
		'label' => 'Workflow path',
		'paths' => '<circle cx="6" cy="19" r="3"></circle><circle cx="18" cy="5" r="3"></circle><path d="M9 19h6a3 3 0 0 0 0-6H9a3 3 0 0 1 0-6h6"></path>',
	),
	'linkedin-square' => array(
		'label' => 'LinkedIn square',
		'paths' => '<rect x="3" y="3" width="18" height="18" rx="3"></rect><path d="M8 11v5M8 8v.01M12 16v-5M16 16v-3a2 2 0 0 0-4 0"></path>',
	),
	'file-lines' => array(
		'label' => 'Document with lines',
		'paths' => '<path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><path d="M14 3v6h6M8 13h8M8 17h5"></path>',
	),
	'megaphone' => array(
		'label' => 'Megaphone',
		'paths' => '<path d="M3 11l14-6v14L3 13z"></path><path d="M7 13v5a2 2 0 0 0 4 0v-3.5"></path><path d="M20 9v6"></path>',
	),
	'grid' => array(
		'label' => 'Grid layout',
		'paths' => '<rect x="3" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="3" width="7" height="7" rx="1.5"></rect><rect x="3" y="14" width="7" height="7" rx="1.5"></rect><rect x="14" y="14" width="7" height="7" rx="1.5"></rect>',
	),
	'network' => array(
		'label' => 'Network hub',
		'paths' => '<circle cx="12" cy="12" r="3"></circle><circle cx="5" cy="5" r="2"></circle><circle cx="19" cy="5" r="2"></circle><circle cx="5" cy="19" r="2"></circle><circle cx="19" cy="19" r="2"></circle><path d="M7 7l3 3M17 7l-3 3M7 17l3-3M17 17l-3-3"></path>',
	),
	'search' => array(
		'label' => 'Search',
		'paths' => '<circle cx="11" cy="11" r="7"></circle><path d="M21 21l-4.3-4.3"></path>',
	),
	'stack' => array(
		'label' => 'Stack',
		'paths' => '<path d="M12 3l9 5-9 5-9-5z"></path><path d="M3 13l9 5 9-5"></path>',
	),
	'clock-hands' => array(
		'label' => 'Clock (hands)',
		'paths' => '<circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path>',
	),
	'checkbox' => array(
		'label' => 'Checked box',
		'paths' => '<rect x="3" y="4" width="18" height="16" rx="2"></rect><path d="M8 12l3 3 5-6"></path>',
	),
	'activity' => array(
		'label' => 'Activity',
		'paths' => '<path d="M3 12h4l3 8 4-16 3 8h4"></path>',
	),
	'office' => array(
		'label' => 'Office building',
		'paths' => '<rect x="4" y="3" width="16" height="18" rx="2"></rect><path d="M9 7h1M14 7h1M9 11h1M14 11h1M9 15h1M14 15h1M10 21v-3h4v3"></path>',
	),
	'shield-check' => array(
		'label' => 'Shield check',
		'paths' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"></path><path d="M9 12l2 2 4-4"></path>',
	),
	'map' => array(
		'label' => 'Map',
		'paths' => '<path d="M9 4L3 6v14l6-2 6 2 6-2V4l-6 2z"></path><path d="M9 4v14M15 6v14"></path>',
	),
	'menu' => array(
		'label' => 'Menu lines',
		'paths' => '<path d="M4 7h16M4 12h16M4 17h10"></path>',
	),
	'office-plain' => array(
		'label' => 'Office building (plain)',
		'paths' => '<rect x="4" y="3" width="16" height="18" rx="2"></rect><path d="M9 7h1M14 7h1M9 11h1M14 11h1M9 15h1M14 15h1"></path>',
	),
	'warning' => array(
		'label' => 'Warning triangle',
		'paths' => '<path d="M12 3l10 18H2z"></path><path d="M12 10v5M12 18v.01"></path>',
	),
	'tag' => array(
		'label' => 'Tag',
		'paths' => '<path d="M20 12l-8 8-9-9V3h8z"></path><circle cx="7.5" cy="7.5" r="1.5"></circle>',
	),
	'eye-outline' => array(
		'label' => 'Eye (outline)',
		'paths' => '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"></path><circle cx="12" cy="12" r="3"></circle>',
	),
	'settings' => array(
		'label' => 'Settings',
		'paths' => '<circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"></path>',
	),
	'graduation' => array(
		'label' => 'Graduation cap',
		'paths' => '<path d="M22 10L12 5 2 10l10 5z"></path><path d="M6 12v5c3 2 9 2 12 0v-5"></path>',
	),
	'lock' => array(
		'label' => 'Lock',
		'paths' => '<rect x="5" y="11" width="14" height="10" rx="2"></rect><path d="M8 11V7a4 4 0 0 1 8 0v4"></path>',
	),
	'sun' => array(
		'label' => 'Sun rays',
		'paths' => '<path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5L18 18M6 18l2.5-2.5M15.5 8.5L18 6"></path>',
	),
	'bell' => array(
		'label' => 'Bell',
		'paths' => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>',
	),
	'globe-lines' => array(
		'label' => 'Globe (meridians)',
		'paths' => '<circle cx="12" cy="12" r="9"></circle><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"></path>',
	),
	'list' => array(
		'label' => 'List',
		'paths' => '<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"></path>',
	),
	'wrench' => array(
		'label' => 'Wrench',
		'paths' => '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.5 2.5-2.4-.6-.6-2.4z"></path>',
	),
	'trending-up' => array(
		'label' => 'Trending up',
		'paths' => '<path d="M3 17l6-6 4 4 8-8"></path><path d="M14 7h7v7"></path>',
	),
	'copy' => array(
		'label' => 'Copy',
		'paths' => '<rect x="9" y="9" width="12" height="12" rx="2"></rect><path d="M5 15V5a2 2 0 0 1 2-2h10"></path>',
	),
	'play-circle' => array(
		'label' => 'Play circle',
		'paths' => '<circle cx="12" cy="12" r="9"></circle><path d="M10 8l6 4-6 4z"></path>',
	),
	'refresh' => array(
		'label' => 'Refresh',
		'paths' => '<path d="M21 12a9 9 0 1 1-3-6.7L21 8M21 3v5h-5"></path>',
	),
	'gift' => array(
		'label' => 'Gift',
		'paths' => '<rect x="3" y="8" width="18" height="13" rx="2"></rect><path d="M12 8v13M3 12h18M12 8S10 3 7.5 4.5 9 8 12 8zM12 8s2-5 4.5-3.5S15 8 12 8z"></path>',
	),
	'cursor-click' => array(
		'label' => 'Cursor click',
		'paths' => '<path d="M9 9l11 4-5 2-2 5z"></path><path d="M5 3v3M3 5h3M8 4l1.5 1.5"></path>',
	),
	'reply' => array(
		'label' => 'Reply',
		'paths' => '<path d="M9 14L4 9l5-5"></path><path d="M4 9h10a6 6 0 0 1 6 6v3"></path>',
	),
	'shield-check-alt' => array(
		'label' => 'Shield check (alt)',
		'paths' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"></path><path d="M8.5 12l2.5 2.5 4.5-5"></path>',
	),
	'message-lines' => array(
		'label' => 'Message with lines',
		'paths' => '<rect x="3" y="4" width="18" height="16" rx="2"></rect><path d="M7 9h10M7 13h6"></path>',
	),
	'bell-alt' => array(
		'label' => 'Bell (alt)',
		'paths' => '<path d="M6 16V11a6 6 0 0 1 12 0v5l2 2H4z"></path><path d="M10 20a2 2 0 0 0 4 0"></path>',
	),
	'inbox-tray' => array(
		'label' => 'Inbox tray',
		'paths' => '<path d="M22 12h-6l-2 3h-4l-2-3H2"></path><path d="M5.5 5h13L22 12v6a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-6z"></path>',
	),
	'file' => array(
		'label' => 'File',
		'paths' => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"></path><path d="M14 3v5h5"></path>',
	),
	'file-text' => array(
		'label' => 'File with text',
		'paths' => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"></path><path d="M14 3v5h5M9 13h6M9 17h4"></path>',
	),
	'ticket' => array(
		'label' => 'Ticket',
		'paths' => '<path d="M3 8a2 2 0 0 0 2-2h14a2 2 0 0 0 2 2v2a2 2 0 0 0 0 4v2a2 2 0 0 0-2 2H5a2 2 0 0 0-2-2v-2a2 2 0 0 0 0-4z"></path>',
	),
	'unlink' => array(
		'label' => 'Unlink',
		'paths' => '<path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7M4 4l16 16"></path>',
	),
	'heart' => array(
		'label' => 'Heart',
		'paths' => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8z"></path>',
	),
	'comment' => array(
		'label' => 'Comment',
		'paths' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>',
	),
	'repeat' => array(
		'label' => 'Repeat',
		'paths' => '<path d="M16 3l4 4-4 4M20 7H4M8 21l-4-4 4-4M4 17h16"></path>',
	),
	'route-check' => array(
		'label' => 'Route check',
		'paths' => '<path d="M8 13l3 3 5-5M3 12l4-4 4 2 4-3 6 5-8 7z"></path>',
	),
	'whatsapp' => array(
		'label' => 'WhatsApp',
		'paths' => '<path d="M3.5 20.5l1.3-4A8.5 8.5 0 1 1 8 19.3z"></path><path d="M9 9.2c.3 2.6 2.9 5.2 5.6 5.6l1-1.3-2-1-1 .8c-.9-.4-1.8-1.3-2.2-2.2l.8-1-1-2z"></path>',
	),
	'hashtag' => array(
		'label' => 'Hashtag',
		'paths' => '<path d="M9 3L7 21M17 3l-2 18M4 8.5h17M3 15.5h17"></path>',
	),
	'table' => array(
		'label' => 'Table',
		'paths' => '<rect x="3" y="3" width="18" height="18" rx="2"></rect><path d="M3 9h18M3 15h18M9 3v18"></path>',
	),
	'x-mark' => array(
		'label' => 'X mark',
		'paths' => '<path d="M6 6l12 12M18 6L6 18"></path>',
	),
	'lock-outline' => array(
		'label' => 'Lock (outline)',
		'paths' => '<rect x="3" y="11" width="18" height="11" rx="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path>',
	),
);
